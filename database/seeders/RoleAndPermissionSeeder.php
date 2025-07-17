<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Users
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@xsize.com'],
            [
                'name' => 'SuperAdmin',
                'password' => Hash::make('1234'),
                'userType' => 'superAdmin',
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@xsize.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('1234'),
                'userType' => 'admin',
                'parent_id' => $superAdmin->id,
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@xsize.com'],
            [
                'name' => 'User',
                'password' => Hash::make('1234'),
                'userType' => 'user',
                'role' => 'user',
                'parent_id' => $admin->id,
            ]
        );

        // 2. Create Roles
        $superAdminRole = Role::firstOrCreate([
            'name' => 'superAdmin',
            'guard_name' => 'admin',
            'admin_id' => $superAdmin->id,
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'admin',
            'admin_id' => $superAdmin->id,
        ]);

        $userRole = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'admin',
            'admin_id' => $superAdmin->id,
        ]);

        // 3. Create Permissions
        $permissions = [
            'manage users',
            'edit posts',
            'view dashboard'
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(
                ['name' => $permissionName, 'guard_name' => 'admin']
            );
        }

        // 4. Assign Permissions to Roles
        $superAdminRole->syncPermissions(Permission::all());

        $adminPermissions = Permission::whereIn('name', ['manage users', 'view dashboard'])->get();
        $adminRole->syncPermissions($adminPermissions);

        $userRole->syncPermissions(Permission::where('name', 'view dashboard')->first());

        // 5. Assign Roles to Users
        $superAdmin->assignRole('superAdmin');
        $admin->assignRole('admin');
        $user->assignRole('user');
    }
}
