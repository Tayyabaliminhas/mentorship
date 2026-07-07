<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Organization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_assign_department_designation_roles_stores_ids_in_users_table()
    {
        // 1. Setup data
        $organization = Organization::create(['name' => 'Test Org']);
        $department = Department::create([
            'name' => 'Test Dept',
            'organization_id' => $organization->id
        ]);
        $role = Role::create([
            'name' => 'TEST_ROLE',
            'organization_id' => $organization->id,
            'department_id' => $department->id,
            'guard_name' => 'web'
        ]);
        $user = User::factory()->create([
            'password' => bcrypt('password')
        ]);

        // 2. Call the endpoint
        $response = $this->postJson('/api/department-designation-assign-roles', [
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'department_id' => $department->id,
            'designation_id' => $role->id,
        ]);

        // 3. Assertions
        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'data' => [
                'user_id' => $user->id,
                'organization_id' => $organization->id,
                'department_id' => $department->id,
                'designation_id' => $role->id,
            ]
        ]);

        // Refresh user from DB
        $user->refresh();

        $this->assertEquals($organization->id, $user->organization_id);
        $this->assertEquals($department->id, $user->department_id);
        $this->assertEquals($role->id, $user->designation_id);
        $this->assertTrue($user->hasRole('TEST_ROLE'));
    }
}
