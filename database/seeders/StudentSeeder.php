<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'student_id' => 'STU-2024-001',
                'admission_id' => 'ADM-2024-001',
                'institute_name' => 'SAHS',
                'program' => 'DPT',
                'academic_session' => '2024-2025',
                'name' => 'John Doe',
                'gender' => 'Male',
                'status' => 'Completed',
            ],
            [
                'student_id' => 'STU-2024-002',
                'admission_id' => 'ADM-2024-002',
                'institute_name' => 'Medical',
                'program' => 'MBBS',
                'academic_session' => '2024-2025',
                'name' => 'Jane Smith',
                'gender' => 'Female',
                'status' => 'Completed',
            ],
            [
                'student_id' => 'STU-2024-003',
                'admission_id' => 'ADM-2024-003',
                'institute_name' => 'SAHS',
                'program' => 'MIT',
                'academic_session' => '2023-2024',
                'name' => 'Ahmed Ali',
                'gender' => 'Male',
                'status' => 'Pending',
            ],
            [
                'student_id' => 'STU-2024-004',
                'admission_id' => 'ADM-2024-004',
                'institute_name' => 'Medical',
                'program' => 'BDS',
                'academic_session' => '2024-2025',
                'name' => 'Fatima Khan',
                'gender' => 'Female',
                'status' => 'Completed',
            ],
            [
                'student_id' => 'STU-2024-005',
                'admission_id' => 'ADM-2024-005',
                'institute_name' => 'SAHS',
                'program' => 'BSN',
                'academic_session' => '2023-2024',
                'name' => 'Muhammad Hassan',
                'gender' => 'Male',
                'status' => 'Pending',
            ],
            [
                'student_id' => 'STU-2024-006',
                'admission_id' => 'ADM-2024-006',
                'institute_name' => 'SAHS',
                'program' => 'B.Sc (Hons) MLT',
                'academic_session' => '2024-2025',
                'name' => 'Ayesha Malik',
                'gender' => 'Female',
                'status' => 'Completed',
            ],
            [
                'student_id' => 'STU-2024-007',
                'admission_id' => 'ADM-2024-007',
                'institute_name' => 'Medical',
                'program' => 'MBBS',
                'academic_session' => '2023-2024',
                'name' => 'Usman Ahmed',
                'gender' => 'Male',
                'status' => 'Completed',
            ],
            [
                'student_id' => 'STU-2024-008',
                'admission_id' => 'ADM-2024-008',
                'institute_name' => 'SAHS',
                'program' => 'B.Sc (Hons) Nutrition',
                'academic_session' => '2024-2025',
                'name' => 'Sara Khan',
                'gender' => 'Female',
                'status' => 'In Progress',
            ],
            [
                'student_id' => 'STU-2024-009',
                'admission_id' => 'ADM-2024-009',
                'institute_name' => 'ION',
                'program' => 'B.Sc (Hons) Optometry',
                'academic_session' => '2024-2025',
                'name' => 'Ali Raza',
                'gender' => 'Male',
                'status' => 'Pending',
            ],
            [
                'student_id' => 'STU-2024-010',
                'admission_id' => 'ADM-2024-010',
                'institute_name' => 'Medical',
                'program' => 'BDS',
                'academic_session' => '2023-2024',
                'name' => 'Hira Mahmood',
                'gender' => 'Female',
                'status' => 'Completed',
            ],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(
                ['student_id' => $student['student_id']],
                $student
            );
        }
    }
}
