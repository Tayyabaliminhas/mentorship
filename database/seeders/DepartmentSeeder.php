<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Department::truncate();
        Schema::enableForeignKeyConstraints();

        foreach (['IT', 'Accounts & Finance', 'Human Resource Management'] as $name) {
            Department::firstOrCreate(
                ['name' => $name],
                ['status' => 'active']
            );
        }
    }
}
