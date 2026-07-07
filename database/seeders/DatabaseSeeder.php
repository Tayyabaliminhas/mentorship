<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            DesignationSeeder::class,
            StudentSeeder::class,
            MentorshipClassSeeder::class,
            MentorshipProgramSeeder::class,
            ConsentFormSeeder::class,
            FacultyWillingnessSeeder::class,
            AgreementFormSeeder::class,
        ]);
    }
}
