<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserAndAdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create or update admin user
        $admin = User::updateOrCreate(
            ['email' => env('Admin_Email','admin@example.com')],
            [
                'name' => 'Admin User',
                'username' => 'admin',
                'mobile_number' => '01012345678', // Valid Egyptian mobile number
                'password' => Hash::make(env('Admin_Password','admin123')),
            ]
        );

        // Create admin role
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // Define permissions
        $permissions = [
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'view-posts',
            'create-posts',
            'edit-posts',
            'delete-posts',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign admin role to user
        $admin->syncRoles(['admin']);

        // Assign permissions to admin role
        $adminRole->syncPermissions($permissions);
    }
}
