<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('designations')->truncate();
        Schema::enableForeignKeyConstraints();

        $designations = [
            'Professor',
            'Associate Professor',
            'Assistant Professor',
            'Lecturer',
            'Registrar',
            'Demonstrator',
            'Instructor',
            'Tutor',
            'Program Coordinator',
            'Administrative Officer',
        ];

        $timestamp = now();
        $payload = [];

        foreach ($designations as $index => $name) {
            $payload[] = [
                'name' => $name,
                'code' => null,
                'status' => 'active',
                'position' => $index + 1,
                'is_hod' => false,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        DB::table('designations')->upsert(
            $payload,
            ['name'],
            ['code', 'status', 'position', 'is_hod', 'updated_at']
        );
    }
}
