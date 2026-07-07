<?php

namespace App\Http\Controllers;

use App\Models\MentorshipClass;
use App\Models\Student;
use App\Http\Requests\StoreMentorshipClassRequest;
use App\Http\Requests\UpdateMentorshipClassRequest;
use Illuminate\Http\Request;

class MentorshipClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MentorshipClass::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('program', 'like', "%{$search}%")
                    ->orWhere('academic_session', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sortField')) {
            $direction = $request->input('sortOrder') == 1 ? 'asc' : 'desc';
            $query->orderBy($request->input('sortField'), $direction);
        } else {
            $query->orderBy('program')->orderBy('academic_session');
        }

        $perPage = $request->input('per_page', 10);

        return response()->json($query->paginate($perPage));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMentorshipClassRequest $request)
    {
        $mentorshipClass = MentorshipClass::create($request->validated());

        return response()->json([
            'message' => 'Mentorship class created successfully',
            'data' => $mentorshipClass,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(MentorshipClass $mentorshipClass)
    {
        return response()->json($mentorshipClass);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMentorshipClassRequest $request, MentorshipClass $mentorshipClass)
    {
        $mentorshipClass->update($request->validated());

        return response()->json([
            'message' => 'Mentorship class updated successfully',
            'data' => $mentorshipClass,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MentorshipClass $mentorshipClass)
    {
        $mentorshipClass->delete();

        return response()->json([
            'message' => 'Mentorship class deleted successfully',
        ]);
    }

    public function options()
    {
        $classes = MentorshipClass::query()
            ->orderBy('program')
            ->orderBy('academic_session')
            ->get()
            ->map(function (MentorshipClass $mentorshipClass) {
                $program = trim((string) $mentorshipClass->program);
                $academicSession = trim((string) $mentorshipClass->academic_session);
                $value = "{$program}|{$academicSession}";

                return [
                    'label' => $mentorshipClass->name ?: "{$program} - {$academicSession}",
                    'value' => $value,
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
        }

        $students = $query
            ->orderBy('program')
            ->orderBy('academic_session')
            ->orderBy('name')
            ->orderBy('student_id')
            ->get()
            ->map(function (Student $student) {
                $studentId = (string) $student->student_id;
                $studentName = trim((string) $student->name);
                $program = trim((string) $student->program);
                $academicSession = trim((string) $student->academic_session);

                return [
                    'label' => $studentName ? "{$studentId} - {$studentName}" : $studentId,
                    'value' => $studentId,
                    'student_id' => $studentId,
                    'student_name' => $studentName ?: null,
                    'class_value' => "{$program}|{$academicSession}",
                    'program' => $program,
                    'academic_session' => $academicSession,
                ];
            })
            ->values();

        return response()->json(['data' => $students]);
    }
}
