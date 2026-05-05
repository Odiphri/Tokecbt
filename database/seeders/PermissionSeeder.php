<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Exam permissions
            ['name' => 'Create Exam', 'slug' => 'create_exam'],
            ['name' => 'Edit Exam', 'slug' => 'edit_exam'],
            ['name' => 'Delete Exam', 'slug' => 'delete_exam'],
            ['name' => 'View Exams', 'slug' => 'view_exams'],
            
            // Student management
            ['name' => 'Manage Students', 'slug' => 'manage_students'],
            ['name' => 'View Students', 'slug' => 'view_students'],
            
            // Staff management
            ['name' => 'Manage Staff', 'slug' => 'manage_staff'],
            
            // Role management
            ['name' => 'Manage Roles', 'slug' => 'manage_roles'],
            
            // Finance
            ['name' => 'Manage Bursary', 'slug' => 'manage_bursary'],
            
            // Exam access
            ['name' => 'Override Exam Access', 'slug' => 'override_exam_access'],
            
            // Reports
            ['name' => 'View Reports', 'slug' => 'view_reports'],
            
            // Attendance
            ['name' => 'Mark Attendance', 'slug' => 'mark_attendance'],
            
            // Settings
            ['name' => 'Manage Settings', 'slug' => 'manage_settings'],
            ['name' => 'Manage Classes', 'slug' => 'manage_classes'],
            ['name' => 'Manage Subjects', 'slug' => 'manage_subjects'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate($permission);
        }
    }
}
