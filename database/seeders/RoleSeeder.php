<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'HOD', 'slug' => 'hod'],
            ['name' => 'Teacher', 'slug' => 'teacher'],
            ['name' => 'CBT Personnel', 'slug' => 'cbt'],
            ['name' => 'Prefect', 'slug' => 'prefect'],
            ['name' => 'Student', 'slug' => 'student'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate($role);
        }
    }
}
