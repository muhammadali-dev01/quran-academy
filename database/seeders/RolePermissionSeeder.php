<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view-admin-dashboard',
            'view-teacher-dashboard',
            'view-student-dashboard',
            'view-parent-dashboard',
            'manage-users',
            'manage-students',
            'manage-teachers',
            'manage-courses',
            'manage-enrollments',
            'manage-fees',
            'manage-payments',
            'manage-flags',
            'manage-announcements',
            'manage-certificates',
            'view-all-reports',
            'manage-classes',
            'view-assigned-students',
            'create-exam',
            'grade-homework',
            'view-my-classes',
            'view-my-fees',
            'view-my-results',
            'upload-homework',
            'view-child-attendance',
            'view-child-results',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Admin role
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo(Permission::all());

        // Teacher role
        $teacherRole = Role::create(['name' => 'teacher', 'guard_name' => 'web']);
        $teacherRole->givePermissionTo([
            'view-teacher-dashboard', 'manage-classes', 'view-assigned-students',
            'create-exam', 'grade-homework',
        ]);

        // Student role
        $studentRole = Role::create(['name' => 'student', 'guard_name' => 'web']);
        $studentRole->givePermissionTo([
            'view-student-dashboard', 'view-my-classes', 'view-my-fees',
            'view-my-results', 'upload-homework',
        ]);

        // Parent role
        $parentRole = Role::create(['name' => 'parent', 'guard_name' => 'web']);
        $parentRole->givePermissionTo([
            'view-parent-dashboard', 'view-child-attendance', 'view-child-results',
        ]);

        // Demo users
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@mushafalnoor.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        $teacher = User::create([
            'name' => 'Teacher Demo',
            'email' => 'teacher@mushafalnoor.com',
            'password' => bcrypt('password123'),
            'role' => 'teacher',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $teacher->assignRole('teacher');

        $student = User::create([
            'name' => 'Student Demo',
            'email' => 'student@mushafalnoor.com',
            'password' => bcrypt('password123'),
            'role' => 'student',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $student->assignRole('student');

        $parent = User::create([
            'name' => 'Parent Demo',
            'email' => 'parent@mushafalnoor.com',
            'password' => bcrypt('password123'),
            'role' => 'parent',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $parent->assignRole('parent');
    }
}