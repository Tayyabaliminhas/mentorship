<?php

namespace Database\Seeders;

use App\Models\MentorshipClass;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MentorshipClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::query()
            ->select('program', 'academic_session')
            ->whereNotNull('program')
            ->where('program', '!=', '')
            ->whereNotNull('academic_session')
            ->where('academic_session', '!=', '')
            ->distinct()
            ->orderBy('program')
            ->orderBy('academic_session')
            ->get()
            ->each(function (Student $student) {
                MentorshipClass::updateOrCreate(
                    [
                        'program' => $student->program,
                        'academic_session' => $student->academic_session,
                    ],
                    [
                        'name' => "{$student->program} - {$student->academic_session}",
                    ]
                );
            });
    }
}
