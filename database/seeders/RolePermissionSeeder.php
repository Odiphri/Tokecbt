<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all roles and permissions
        $adminRole = Role::where('slug', 'admin')->first();
        $hodRole = Role::where('slug', 'hod')->first();
        $teacherRole = Role::where('slug', 'teacher')->first();
        $cbtRole = Role::where('slug', 'cbt')->first();
        $prefectRole = Role::where('slug', 'prefect')->first();
        $studentRole = Role::where('slug', 'student')->first();

        // Get all permissions
        $permissions = Permission::all();
        $permissionMap = [];
        foreach ($permissions as $perm) {
            $permissionMap[$perm->slug] = $perm->id;
        }

        // ADMIN - Full access to everything
        $adminPerms = [
            'create_exam', 'edit_exam', 'delete_exam', 'view_exams',
            'manage_students', 'view_students',
            'manage_staff',
            'manage_roles',
            'manage_bursary',
            'override_exam_access',
            'view_reports',
            'mark_attendance',
            'manage_settings',
            'manage_classes',
            'manage_subjects',
        ];
        foreach ($adminPerms as $perm) {
            if (isset($permissionMap[$perm])) {
                $adminRole->permissions()->attach($permissionMap[$perm]);
            }
        }

        // HOD - Academic control, no finance
        $hodPerms = [
            'create_exam', 'edit_exam', 'view_exams',
            'manage_students', 'view_students',
            'override_exam_access',
            'view_reports',
            'manage_classes',
            'manage_subjects',
        ];
        foreach ($hodPerms as $perm) {
            if (isset($permissionMap[$perm])) {
                $hodRole->permissions()->attach($permissionMap[$perm]);
            }
        }

        // TEACHER - Own class and subjects only
        $teacherPerms = [
            'create_exam', 'edit_exam', 'view_exams',
            'manage_students', 'view_students',
            'mark_attendance',
        ];
        foreach ($teacherPerms as $perm) {
            if (isset($permissionMap[$perm])) {
                $teacherRole->permissions()->attach($permissionMap[$perm]);
            }
        }

        // CBT PERSONNEL - Exams and questions only
        $cbtPerms = [
            'create_exam', 'edit_exam', 'delete_exam', 'view_exams',
        ];
        foreach ($cbtPerms as $perm) {
            if (isset($permissionMap[$perm])) {
                $cbtRole->permissions()->attach($permissionMap[$perm]);
            }
        }

        // PREFECT - View students only
        $prefectPerms = [
            'view_students',
            'manage_students', // Limited to editing student info
        ];
        foreach ($prefectPerms as $perm) {
            if (isset($permissionMap[$perm])) {
                $prefectRole->permissions()->attach($permissionMap[$perm]);
            }
        }

        // STUDENT - Take exams and view profile
        // Students have no explicit permissions, they access through exam rules
    }
}
