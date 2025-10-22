<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CoursePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create course-related permissions
        $permissions = [
            'view-courses',
            'add-course',
            'edit-courses',
            'delete-courses',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Assign all course permissions to superadmin role
        $superAdminRole = Role::where('name', 'superadmin')->first();
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($permissions);
        }

        // Also try to assign to admins role if it exists
        $adminRole = Role::where('name', 'admins')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($permissions);
        }

        // Also try to assign to admin role if it exists
        $adminRole2 = Role::where('name', 'admin')->first();
        if ($adminRole2) {
            $adminRole2->givePermissionTo($permissions);
        }

        $this->command->info('Course permissions created and assigned successfully!');
    }
}