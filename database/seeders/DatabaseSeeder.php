<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and permissions first
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        // Create test users with different roles
        $adminRole = Role::where('slug', 'admin')->first();
        $studentRole = Role::where('slug', 'student')->first();
        $teacherRole = Role::where('slug', 'teacher')->first();
        $hodRole = Role::where('slug', 'hod')->first();
        $cbtRole = Role::where('slug', 'cbt')->first();
        $prefectRole = Role::where('slug', 'prefect')->first();

        // Create Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@tokecbt.com',
            'role_id' => $adminRole->id,
        ]);

        // Create HOD
        User::factory()->create([
            'name' => 'HOD User',
            'email' => 'hod@tokecbt.com',
            'role_id' => $hodRole->id,
        ]);

        // Create Teacher
        User::factory()->create([
            'name' => 'Teacher User',
            'email' => 'teacher@tokecbt.com',
            'role_id' => $teacherRole->id,
        ]);

        // Create CBT Personnel
        User::factory()->create([
            'name' => 'CBT Personnel',
            'email' => 'cbt@tokecbt.com',
            'role_id' => $cbtRole->id,
        ]);

        // Create Student
        User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@tokecbt.com',
            'role_id' => $studentRole->id,
        ]);

        // Create Prefect
        User::factory()->create([
            'name' => 'Prefect User',
            'email' => 'prefect@tokecbt.com',
            'role_id' => $prefectRole->id,
        ]);
    }
}
