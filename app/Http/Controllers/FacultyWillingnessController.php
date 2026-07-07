<?php

namespace App\Http\Controllers;

use App\Models\FacultyWillingness;
use App\Models\Designation;
use App\Models\mentorshipProgram;
use App\Models\User;
use App\Http\Requests\StoreFacultyWillingnessRequest;
use App\Http\Requests\UpdateFacultyWillingnessRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FacultyWillingnessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = FacultyWillingness::with(['mentorshipProgram:id,name', 'assignedBy:id,first_name,last_name']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('mentorshipProgram', function ($programQuery) use ($search) {
                        $programQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('assignedBy', function ($userQuery) use ($search) {
                        $userQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('sortField')) {
            $direction = $request->input('sortOrder') == 1 ? 'asc' : 'desc';
            $query->orderBy($request->input('sortField'), $direction);
        } else {
            $query->orderByDesc('created_at');
        }

        $paginated = $query->paginate($request->input('per_page', 10));

        $paginated->getCollection()->transform(fn (FacultyWillingness $willingness) => $this->formatWillingness($willingness));

        return response()->json($paginated);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFacultyWillingnessRequest $request)
    {
        $data = $request->validated();
        $data['assigned_by'] = auth()->id();
        $data['submitted_employees'] = [];

        $facultyWillingness = FacultyWillingness::create($data);

        return response()->json([
            'message' => 'Faculty willingness assigned successfully',
            'data' => $this->formatWillingness($facultyWillingness->load(['mentorshipProgram', 'assignedBy'])),
            'status' => true,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(FacultyWillingness $facultyWillingness)
    {
        return response()->json([
            'data' => $this->formatWillingness($facultyWillingness->load(['mentorshipProgram', 'assignedBy'])),
            'status' => true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFacultyWillingnessRequest $request, FacultyWillingness $facultyWillingness)
    {
        $facultyWillingness->update($request->validated());

        return response()->json([
            'message' => 'Faculty willingness updated successfully',
            'data' => $this->formatWillingness($facultyWillingness->fresh(['mentorshipProgram', 'assignedBy'])),
            'status' => true,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FacultyWillingness $facultyWillingness)
    {
        $facultyWillingness->delete();

        return response()->json([
            'message' => 'Faculty willingness deleted successfully',
            'status' => true,
        ]);
    }

    public function designations()
    {
        $designations = Designation::query()
            ->where('status', 'active')
            ->orderBy('position')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Designation $designation) => [
                'label' => $designation->name,
                'value' => $designation->id,
            ])
            ->values();

        return response()->json(['data' => $designations]);
    }

    public function employees(Request $request)
    {
        $designationIds = collect(explode(',', (string) $request->input('designations', '')))
            ->map(fn ($id) => (int) trim($id))
            ->filter()
            ->values();

        $assignTo = $request->input('assign_to', 'select_all');
        $search = trim((string) $request->input('search', ''));

        $query = User::query()
            ->withoutTrashed()
            ->with(['department:id,name', 'designation:id,name'])
            ->where('status', 'active');

        if ($designationIds->isNotEmpty()) {
            $query->whereIn('designation_id', $designationIds);
        }

        if ($assignTo === 'faculty') {
            $query->whereHas('designation', fn ($q) => $this->facultyDesignationFilter($q));
        } elseif ($assignTo === 'staff') {
            $query->where(function ($staffQuery) {
                $staffQuery->whereDoesntHave('designation')
                    ->orWhereHas('designation', fn ($q) => $this->facultyDesignationFilter($q, true));
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('department', fn ($departmentQuery) => $departmentQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('designation', fn ($designationQuery) => $designationQuery->where('name', 'like', "%{$search}%"));
            });
        }

        $employees = $query
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get()
            ->map(fn (User $user) => [
                'label' => $this->formatEmployeeLabel($user),
                'value' => $user->id,
                'id' => $user->id,
                'name' => $user->full_name,
                'employee_id' => $user->username ?: $user->id,
                'department' => $user->department?->name,
                'designation' => $user->designation?->name,
                'phone' => $user->phone,
            ])
            ->values();

        return response()->json(['data' => $employees]);
    }

    private function formatWillingness(FacultyWillingness $willingness): array
    {
        $assignedCount = count($willingness->selected_employees ?? []);
        $submittedCount = count($willingness->submitted_employees ?? []);
        $employeeIds = collect($willingness->selected_employees ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->values();
        $submittedEmployeeIds = collect($willingness->submitted_employees ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->values();
        $employees = $employeeIds->isEmpty()
            ? collect()
            : User::query()
                ->with(['department:id,name', 'designation:id,name'])
                ->whereIn('id', $employeeIds)
                ->get()
                ->keyBy('id');

        return [
            'id' => $willingness->id,
            'title' => $willingness->title,
            'mentorship_program_id' => $willingness->mentorship_program_id,
            'mentorship_program' => $willingness->mentorshipProgram
                ? ['id' => $willingness->mentorshipProgram->id, 'name' => $willingness->mentorshipProgram->name]
                : null,
            'from_date' => optional($willingness->from_date)->format('Y-m-d'),
            'to_date' => optional($willingness->to_date)->format('Y-m-d'),
            'from_date_display' => $this->displayDate($willingness->from_date),
            'to_date_display' => $this->displayDate($willingness->to_date),
            'assign_to' => $willingness->assign_to,
            'selected_designations' => $willingness->selected_designations ?? [],
            'selected_employees' => $willingness->selected_employees ?? [],
            'submitted_employees' => $willingness->submitted_employees ?? [],
            'selected_employee_details' => $employeeIds
                ->map(function ($employeeId) use ($employees, $submittedEmployeeIds) {
                    $employee = $employees->get($employeeId);

                    return [
                        'id' => $employeeId,
                        'name' => $employee?->full_name ?? "Employee #{$employeeId}",
                        'employee_id' => $employee?->username ?: $employeeId,
                        'department' => $employee?->department?->name,
                        'designation' => $employee?->designation?->name,
                        'phone' => $employee?->phone,
                        'status' => $submittedEmployeeIds->contains($employeeId) ? 'Submitted' : 'Pending',
                    ];
                })
                ->values(),
            'assigned_by' => $willingness->assignedBy?->full_name ?? 'N/A',
            'total_submission' => "{$submittedCount}/{$assignedCount}",
            'date_added' => $this->displayDate($willingness->created_at),
            'created_at' => optional($willingness->created_at)->format('Y-m-d H:i:s'),
        ];
    }

    private function displayDate($date): ?string
    {
        if (!$date) {
            return null;
        }

        return Carbon::parse($date)->format('l - F, d Y');
    }

    private function formatEmployeeLabel(User $user): string
    {
        $employeeId = $user->username ?: $user->id;
        $department = $user->department?->name ?: 'N/A';
        $designation = $user->designation?->name ?: 'N/A';
        $phone = $user->phone ?: 'N/A';

        return "{$user->full_name} (Employee ID: {$employeeId}, Department: {$department}, Designation: {$designation})({$phone})";
    }

    private function facultyDesignationFilter($query, bool $inverse = false)
    {
        $keywords = ['Professor', 'Lecturer', 'Registrar', 'Demonstrator', 'Instructor', 'Tutor'];

        return $query->where(function ($q) use ($keywords, $inverse) {
            foreach ($keywords as $keyword) {
                $method = $inverse ? 'where' : 'orWhere';
                $operator = $inverse ? 'not like' : 'like';
                $q->{$method}('name', $operator, "%{$keyword}%");
            }
        });
    }
}
