<?php

namespace App\Http\Controllers;

use App\Models\AgreementForm;
use App\Models\FacultyWillingness;
use App\Models\MentorshipClass;
use App\Models\Student;
use App\Models\User;
use App\Http\Requests\StoreAgreementFormRequest;
use App\Http\Requests\UpdateAgreementFormRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AgreementFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AgreementForm::with([
            'mentorshipProgram:id,name',
            'facultyWillingness:id,title,mentorship_program_id',
            'facultyWillingness.mentorshipProgram:id,name',
            'assignedBy:id,first_name,last_name',
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('facultyWillingness', fn ($willingnessQuery) => $willingnessQuery->where('title', 'like', "%{$search}%"))
                    ->orWhereHas('mentorshipProgram', fn ($programQuery) => $programQuery->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('sortField')) {
            $direction = $request->input('sortOrder') == 1 ? 'asc' : 'desc';
            $query->orderBy($request->input('sortField'), $direction);
        } else {
            $query->orderByDesc('created_at');
        }

        $paginated = $query->paginate($request->input('per_page', 10));
        $paginated->getCollection()->transform(fn (AgreementForm $agreementForm) => $this->formatAgreement($agreementForm));

        return response()->json($paginated);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAgreementFormRequest $request)
    {
        $data = $request->validated();
        $data['selected_employees'] = $this->filterEmployeesByWillingness(
            $data['faculty_willingness_id'],
            $data['selected_employees'] ?? []
        );
        $data['assigned_by'] = auth()->id();
        $data['submitted_students'] = [];

        $agreementForm = AgreementForm::create($data);

        return response()->json([
            'message' => 'Agreement form assigned successfully',
            'data' => $this->formatAgreement($agreementForm->load([
                'mentorshipProgram',
                'facultyWillingness.mentorshipProgram',
                'assignedBy',
            ])),
            'status' => true,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(AgreementForm $agreementForm)
    {
        return response()->json([
            'data' => $this->formatAgreement($agreementForm->load([
                'mentorshipProgram',
                'facultyWillingness.mentorshipProgram',
                'assignedBy',
            ])),
            'status' => true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAgreementFormRequest $request, AgreementForm $agreementForm)
    {
        $data = $request->validated();
        $data['selected_employees'] = $this->filterEmployeesByWillingness(
            $data['faculty_willingness_id'],
            $data['selected_employees'] ?? []
        );

        $agreementForm->update($data);

        return response()->json([
            'message' => 'Agreement form updated successfully',
            'data' => $this->formatAgreement($agreementForm->fresh([
                'mentorshipProgram',
                'facultyWillingness.mentorshipProgram',
                'assignedBy',
            ])),
            'status' => true,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AgreementForm $agreementForm)
    {
        $agreementForm->delete();

        return response()->json([
            'message' => 'Agreement form deleted successfully',
            'status' => true,
        ]);
    }

    public function willingnessOptions(Request $request)
    {
        $query = FacultyWillingness::with('mentorshipProgram:id,name')->orderByDesc('created_at');

        if ($request->filled('mentorship_program_id')) {
            $query->where('mentorship_program_id', $request->input('mentorship_program_id'));
        }

        $forms = $query->get()
            ->map(fn (FacultyWillingness $willingness) => [
                'id' => $willingness->id,
                'title' => $willingness->title,
                'mentorship_program_id' => $willingness->mentorship_program_id,
                'mentorship_program' => $willingness->mentorshipProgram?->name,
            ])
            ->values();

        return response()->json(['data' => $forms]);
    }

    public function programs()
    {
        $programs = Student::query()
            ->whereNotNull('program')
            ->where('program', '!=', '')
            ->distinct()
            ->orderBy('program')
            ->pluck('program')
            ->map(fn ($program) => ['label' => $program, 'value' => $program])
            ->values();

        return response()->json(['data' => $programs]);
    }

    public function employees(Request $request)
    {
        if (!$request->filled('faculty_willingness_id')) {
            return response()->json(['data' => []]);
        }

        $selectedEmployeeIds = collect();

        $facultyWillingness = FacultyWillingness::find($request->input('faculty_willingness_id'));
        $selectedEmployeeIds = collect($facultyWillingness?->selected_employees ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->values();

        if ($selectedEmployeeIds->isEmpty()) {
            return response()->json(['data' => []]);
        }

        $search = trim((string) $request->input('search', ''));
        $assignedStudentsByEmployee = $this->employeeStudentAssignments(
            (int) $request->input('mentorship_program_id'),
            (int) $request->input('faculty_willingness_id')
        );

        $query = User::query()
            ->withoutTrashed()
            ->with(['department:id,name', 'designation:id,name'])
            ->where('status', 'active');

        if ($selectedEmployeeIds->isNotEmpty()) {
            $query->whereIn('id', $selectedEmployeeIds);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhereHas('department', fn ($departmentQuery) => $departmentQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('designation', fn ($designationQuery) => $designationQuery->where('name', 'like', "%{$search}%"));
            });
        }

        $employees = $query
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get()
            ->map(function (User $user) use ($assignedStudentsByEmployee) {
                $assignedStudents = $assignedStudentsByEmployee->get($user->id, collect())->values();

                return [
                    'label' => $this->formatEmployeeLabel($user),
                    'value' => $user->id,
                    'id' => $user->id,
                    'name' => $user->full_name,
                    'employee_id' => $user->username ?: $user->id,
                    'department' => $user->department?->name,
                    'designation' => $user->designation?->name,
                    'assigned_students' => $assignedStudents->all(),
                    'assigned_students_count' => $assignedStudents->count(),
                ];
            })
            ->values();

        return response()->json(['data' => $employees]);
    }

    public function classes(Request $request)
    {
        $programs = collect(explode(',', (string) $request->input('programs', '')))
            ->map(fn ($program) => trim($program))
            ->filter()
            ->values();

        $query = MentorshipClass::query();

        if ($programs->isNotEmpty()) {
            $query->whereIn('program', $programs);
        }

        $classes = $query
            ->orderBy('program')
            ->orderBy('academic_session')
            ->get()
            ->map(function (MentorshipClass $mentorshipClass) {
                $program = trim((string) $mentorshipClass->program);
                $academicSession = trim((string) $mentorshipClass->academic_session);

                return [
                    'label' => $mentorshipClass->name ?: "{$program} - {$academicSession}",
                    'value' => "{$program}|{$academicSession}",
                    'program' => $program,
                    'academic_session' => $academicSession,
                ];
            })
            ->values();

        return response()->json(['data' => $classes]);
    }

    public function students(Request $request)
    {
        $selectedClasses = collect(explode(',', (string) $request->input('classes', '')))
            ->map(fn ($value) => trim($value))
            ->filter()
            ->values();
        $programs = collect(explode(',', (string) $request->input('programs', '')))
            ->map(fn ($program) => trim($program))
            ->filter()
            ->values();
        $assignedStudentIds = $this->assignedStudentIdsForProgram(
            (int) $request->input('mentorship_program_id')
        );

        $query = Student::query()
            ->select('student_id', 'name', 'program', 'academic_session')
            ->whereNotNull('student_id')
            ->where('student_id', '!=', '');

        if ($selectedClasses->isNotEmpty()) {
            $query->where(function ($classQuery) use ($selectedClasses) {
                foreach ($selectedClasses as $classValue) {
                    [$program, $academicSession] = array_pad(explode('|', $classValue, 2), 2, null);

                    $classQuery->orWhere(function ($q) use ($program, $academicSession) {
                        $q->where('program', $program);

                        if ($academicSession !== null && $academicSession !== '') {
                            $q->where('academic_session', $academicSession);
                        }
                    });
                }
            });
        } elseif ($programs->isNotEmpty()) {
            $query->whereIn('program', $programs);
        }

        $studentRecords = $query
            ->orderBy('program')
            ->orderBy('academic_session')
            ->orderBy('name')
            ->get();

        $missingAssignedStudentIds = $assignedStudentIds
            ->diff($studentRecords->pluck('student_id')->map(fn ($studentId) => (string) $studentId))
            ->values();

        if ($missingAssignedStudentIds->isNotEmpty()) {
            $assignedStudentRecords = Student::query()
                ->select('student_id', 'name', 'program', 'academic_session')
                ->whereIn('student_id', $missingAssignedStudentIds)
                ->orderBy('program')
                ->orderBy('academic_session')
                ->orderBy('name')
                ->get();

            $studentRecords = $studentRecords->merge($assignedStudentRecords);
        }

        $students = $studentRecords
            ->unique('student_id')
            ->sortBy([
                ['program', 'asc'],
                ['academic_session', 'asc'],
                ['name', 'asc'],
            ])
            ->map(fn (Student $student) => $this->formatStudentOption($student, $assignedStudentIds))
            ->values();

        return response()->json(['data' => $students]);
    }

    private function formatStudentOption(Student $student, $assignedStudentIds): array
    {
        $studentId = (string) $student->student_id;
        $className = trim((string) $student->program . ($student->academic_session ? " - {$student->academic_session}" : ''));
        $studentName = $student->name ? "{$studentId} - {$student->name}" : $studentId;
        $isAssigned = $assignedStudentIds->contains($studentId);

        return [
            'label' => $className ? "{$studentName} ({$className})" : $studentName,
            'value' => $studentId,
            'disabled' => $isAssigned,
            'disabled_reason' => $isAssigned ? 'Already assigned' : null,
            'student_id' => $studentId,
            'student_name' => $student->name,
            'class_name' => $className,
            'program' => $student->program,
            'academic_session' => $student->academic_session,
        ];
    }

    private function assignedStudentIdsForProgram(int $mentorshipProgramId)
    {
        if (!$mentorshipProgramId) {
            return collect();
        }

        return AgreementForm::query()
            ->where('mentorship_program_id', $mentorshipProgramId)
            ->get(['selected_students'])
            ->flatMap(fn (AgreementForm $agreementForm) => $agreementForm->selected_students ?? [])
            ->map(fn ($studentId) => (string) $studentId)
            ->filter()
            ->unique()
            ->values();
    }

    public function sample()
    {
        return $this->downloadSpreadsheet('agreement_sample.xlsx', [
            ['title', 'mentorship_program', 'willingness_form', 'from_date', 'to_date', 'program', 'employee_id', 'class', 'student_id'],
            ['MENTOR-MENTEE AGREEMENT SAMPLE', 'Mentorship Program 2026', 'Mentorship Willingness Form 2026', now()->format('Y-m-d'), now()->addMonth()->format('Y-m-d'), 'MBBS', '0001-0001', 'MBBS|2025-2026', 'STU-2026-001'],
        ]);
    }

    public function emailSample()
    {
        return $this->downloadCsv('agreement_email_sample.csv', [
            ['email', 'name', 'student_id'],
            ['student@example.com', 'Student Name', 'STU-2026-001'],
        ]);
    }

    public function uploadXlsx(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);

        return $this->storeUploadedFile($request, 'file', 'agreement-xlsx');
    }

    public function uploadEmailCsv(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:5120']]);

        return $this->storeUploadedFile($request, 'file', 'agreement-email-csv');
    }

    private function formatAgreement(AgreementForm $agreementForm): array
    {
        return [
            'id' => $agreementForm->id,
            'title' => $agreementForm->title,
            'mentorship_program_id' => $agreementForm->mentorship_program_id,
            'mentorship_program' => $agreementForm->mentorshipProgram
                ? ['id' => $agreementForm->mentorshipProgram->id, 'name' => $agreementForm->mentorshipProgram->name]
                : null,
            'faculty_willingness_id' => $agreementForm->faculty_willingness_id,
            'faculty_willingness' => $agreementForm->facultyWillingness
                ? [
                    'id' => $agreementForm->facultyWillingness->id,
                    'title' => $agreementForm->facultyWillingness->title,
                    'program' => $agreementForm->facultyWillingness->mentorshipProgram?->name,
                ]
                : null,
            'from_date' => optional($agreementForm->from_date)->format('Y-m-d'),
            'to_date' => optional($agreementForm->to_date)->format('Y-m-d'),
            'selected_programs' => $agreementForm->selected_programs ?? [],
            'selected_employees' => $agreementForm->selected_employees ?? [],
            'selected_classes' => $agreementForm->selected_classes ?? [],
            'selected_students' => $agreementForm->selected_students ?? [],
            'submitted_students' => $agreementForm->submitted_students ?? [],
            'selected_program_details' => $this->selectedProgramDetails($agreementForm->selected_programs ?? []),
            'selected_employee_details' => $this->selectedEmployeeDetails($agreementForm->selected_employees ?? []),
            'selected_class_details' => $this->selectedClassDetails($agreementForm->selected_classes ?? []),
            'selected_student_details' => $this->selectedStudentDetails($agreementForm->selected_students ?? []),
            'agreement_groups' => $this->agreementGroups($agreementForm),
            'date_added' => $this->displayDate($agreementForm->created_at),
            'created_at' => optional($agreementForm->created_at)->format('Y-m-d H:i:s'),
            'assigned_by' => $agreementForm->assignedBy?->full_name ?? 'N/A',
        ];
    }

    private function selectedProgramDetails(array $programs): array
    {
        return collect($programs)
            ->filter()
            ->map(fn ($program) => ['label' => $program, 'value' => $program])
            ->values()
            ->all();
    }

    private function filterEmployeesByWillingness(int $facultyWillingnessId, array $employeeIds): array
    {
        $allowedEmployeeIds = collect(FacultyWillingness::find($facultyWillingnessId)?->selected_employees ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->values();

        if ($allowedEmployeeIds->isEmpty()) {
            return [];
        }

        return collect($employeeIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $allowedEmployeeIds->contains($id))
            ->values()
            ->all();
    }

    private function selectedEmployeeDetails(array $employeeIds): array
    {
        $ids = collect($employeeIds)->filter()->values();

        if ($ids->isEmpty()) {
            return [];
        }

        return User::query()
            ->withoutTrashed()
            ->with(['department:id,name', 'designation:id,name'])
            ->whereIn('id', $ids)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'label' => $this->formatEmployeeLabel($user),
                'name' => $user->full_name,
                'employee_id' => $user->username ?: $user->id,
                'department' => $user->department?->name,
                'designation' => $user->designation?->name,
            ])
            ->values()
            ->all();
    }

    private function selectedClassDetails(array $classes): array
    {
        return collect($classes)
            ->filter()
            ->map(function ($classValue) {
                [$program, $academicSession] = array_pad(explode('|', (string) $classValue, 2), 2, '');

                return [
                    'label' => trim($program . ($academicSession ? " - {$academicSession}" : '')),
                    'value' => $classValue,
                    'program' => $program,
                    'academic_session' => $academicSession,
                ];
            })
            ->values()
            ->all();
    }

    private function selectedStudentDetails(array $studentIds): array
    {
        $ids = collect($studentIds)->filter()->map(fn ($id) => (string) $id)->values();

        if ($ids->isEmpty()) {
            return [];
        }

        return Student::query()
            ->select('student_id', 'name', 'program', 'academic_session')
            ->whereIn('student_id', $ids)
            ->orderBy('program')
            ->orderBy('academic_session')
            ->orderBy('name')
            ->get()
            ->map(function (Student $student) {
                $className = trim((string) $student->program . ($student->academic_session ? " - {$student->academic_session}" : ''));
                $studentName = $student->name ? "{$student->student_id} - {$student->name}" : (string) $student->student_id;

                return [
                    'student_id' => (string) $student->student_id,
                    'student_name' => $student->name,
                    'label' => $className ? "{$studentName} ({$className})" : $studentName,
                    'class_name' => $className,
                    'program' => $student->program,
                    'academic_session' => $student->academic_session,
                ];
            })
            ->values()
            ->all();
    }

    private function agreementGroups(AgreementForm $agreementForm): array
    {
        $employees = collect($this->selectedEmployeeDetails($agreementForm->selected_employees ?? []))->values();
        $students = collect($this->selectedStudentDetails($agreementForm->selected_students ?? []));
        $classes = collect($this->selectedClassDetails($agreementForm->selected_classes ?? []));

        if ($classes->isEmpty()) {
            $classes = collect($agreementForm->selected_programs ?? [])
                ->filter()
                ->map(fn ($program) => [
                    'label' => $program,
                    'value' => $program,
                    'program' => $program,
                    'academic_session' => '',
                ])
                ->values();
        }

        if ($classes->isEmpty()) {
            $classes = collect([[
                'label' => $agreementForm->title,
                'value' => 'agreement',
                'program' => '',
                'academic_session' => '',
            ]]);
        }

        $groups = collect();
        $groupNumber = 1;

        $classes->values()->each(function ($class) use ($agreementForm, $employees, $students, $groups, &$groupNumber) {
            $classStudents = $students->filter(function ($student) use ($class) {
                if (($class['program'] ?? '') === '') {
                    return true;
                }

                $sameProgram = $student['program'] === ($class['program'] ?? null);
                $sameSession = empty($class['academic_session']) || $student['academic_session'] === $class['academic_session'];

                return $sameProgram && $sameSession;
            })->values();

            $studentChunks = $classStudents->isNotEmpty()
                ? $classStudents->chunk(4)
                : collect([collect()]);

            $studentChunks->each(function ($chunk) use ($agreementForm, $employees, $groups, &$groupNumber) {
                $mentor = $employees->get(($groupNumber - 1) % max($employees->count(), 1));
                $confirmedByMentor = collect($agreementForm->submitted_students ?? [])
                    ->intersect($chunk->pluck('student_id'))
                    ->count();

                $groups->push([
                    'id' => $groupNumber,
                    'title' => "{$agreementForm->title} - Group {$groupNumber}",
                    'total_mentees' => $chunk->count(),
                    'confirmed_by_mentees' => $chunk->count(),
                    'confirmed_by_mentor' => $confirmedByMentor,
                    'mentor_id' => $mentor['id'] ?? null,
                    'mentor_name' => $mentor['name'] ?? 'N/A',
                    'department' => $mentor['department'] ?? 'N/A',
                    'students' => $chunk->values()->all(),
                ]);

                $groupNumber++;
            });
        });

        return $groups->values()->all();
    }

    private function employeeStudentAssignments(int $mentorshipProgramId, int $facultyWillingnessId)
    {
        if (!$mentorshipProgramId || !$facultyWillingnessId) {
            return collect();
        }

        $assignments = collect();

        AgreementForm::query()
            ->where('mentorship_program_id', $mentorshipProgramId)
            ->where('faculty_willingness_id', $facultyWillingnessId)
            ->get(['id', 'selected_employees', 'selected_students'])
            ->each(function (AgreementForm $agreementForm) use ($assignments) {
                $employeeIds = collect($agreementForm->selected_employees ?? [])
                    ->map(fn ($id) => (int) $id)
                    ->filter()
                    ->values();

                if ($employeeIds->isEmpty()) {
                    return;
                }

                $students = collect($this->selectedStudentDetails($agreementForm->selected_students ?? []));

                if ($students->isEmpty()) {
                    return;
                }

                $students->chunk(4)->values()->each(function ($chunk, $index) use ($employeeIds, $assignments) {
                    $employeeId = $employeeIds->get($index % $employeeIds->count());

                    if (!$assignments->has($employeeId)) {
                        $assignments->put($employeeId, collect());
                    }

                    $assignments->get($employeeId)->push(...$chunk->all());
                });
            });

        return $assignments->map(fn ($students) => $students->unique('student_id')->values());
    }

    private function displayDate($date): ?string
    {
        return $date ? Carbon::parse($date)->format('l - F, d Y') : null;
    }

    private function formatEmployeeLabel(User $user): string
    {
        $employeeId = $user->username ?: $user->id;
        $department = $user->department?->name ?: 'N/A';
        $designation = $user->designation?->name ?: 'N/A';

        return "{$user->full_name} (Employee ID: {$employeeId}, Department: {$department}, Designation: {$designation})";
    }

    private function downloadSpreadsheet(string $fileName, array $rows)
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->fromArray($rows);
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(fn () => $writer->save('php://output'), $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function downloadCsv(string $fileName, array $rows)
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->fromArray($rows);
        $writer = new Csv($spreadsheet);

        return response()->streamDownload(fn () => $writer->save('php://output'), $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function storeUploadedFile(Request $request, string $field, string $folder)
    {
        $path = $request->file($field)->store("agreement-forms/{$folder}", 'public');

        return response()->json([
            'message' => 'File uploaded successfully',
            'data' => [
                'path' => $path,
                'url' => Storage::disk('public')->url($path),
            ],
            'status' => true,
        ]);
    }
}
