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

        $superAdmin = User::create([
            'name' => 'SuperAdmin',
            'email' => 'superadmin@xsize.com',
            'password' => Hash::make('1234'),
            'role' => 'superAdmin',
            'userType' => 'superAdmin',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@xsize.com',
            'password' => Hash::make('1234'),
            'role' => 'admin',
            'userType' => 'admin',
            'parent_id' => $superAdmin->id,
        ]);

        $user = User::create([
            'name' => 'User',
            'email' => 'user@xsize.com',
            'password' => Hash::make('1234'),
            'role' => 'user',
            'userType' => 'user',
            'parent_id' => $admin->id,
        ]);

        $user2 = User::create([
            'name' => 'User2',
            'email' => 'user2@xsize.com',
            'password' => Hash::make('1234'),
            'role' => 'user',
            'userType' => 'user',
            'parent_id' => $admin->id,
        ]);

        // --------------------------------------------------
        // 5. Assign the Spatie Role to Each User
        // --------------------------------------------------
        // Loop over users and assign roles based on the 'role' field in the users table.

        // --------------------------------------------------
        // 1. Create Roles with guard_name set to 'web'
        // --------------------------------------------------
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'superAdmin', 'guard_name' => 'web', 'admin_id' => 1]
        );
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'web', 'admin_id' => 1]
        );
        $userRole = Role::firstOrCreate(
            ['name' => 'user', 'guard_name' => 'web', 'admin_id' => 1]
        );

        // --------------------------------------------------
        // 2. Create Permissions (example permissions)
        // --------------------------------------------------
        $permissions = [
            'manage users',
            'edit posts',
            'view dashboard'
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(
                ['name' => $permissionName, 'guard_name' => 'web']
            );
        }

        // --------------------------------------------------
        // 3. Assign Permissions to Roles
        // --------------------------------------------------
        // SuperAdmin gets all permissions
        $superAdminRole->syncPermissions(Permission::all());

        // Admin gets a subset of permissions (customize as needed)
        $adminPermissions = Permission::whereIn('name', ['manage users', 'view dashboard'])->get();
        $adminRole->syncPermissions($adminPermissions);

        // Users get the 'view dashboard' permission
        $userRole->syncPermissions(Permission::where('name', 'view dashboard')->first());

        // --------------------------------------------------
        // 4. Create Sample Users (if needed)
        // --------------------------------------------------
        // Uncomment or modify the below code if you need to recreate the sample users.
        // $users = User::all();
        // foreach ($users as $user) {
        //     if ($user->role) {
        //         $user->assignRole($user->role);
        //     }
        // }
    }
}
