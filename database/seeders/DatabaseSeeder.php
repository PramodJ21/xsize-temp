<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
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

        $raghunath = User::firstOrCreate(
            ['email' => 'raghunath@xsize.com'],
            [
                'name' => 'Raghunath',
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
                'parent_id' => $admin->id,
            ]
        );

        $rathod = User::firstOrCreate(
            ['email' => 'rathod@xsize.com'],
            [
                'name' => 'rathod',
                'password' => Hash::make('1234'),
                'userType' => 'user',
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
            'view size',
            'view case',
            'view type',
            'view quality',
            'view unit',
            'view Brand',
            'view dd',
            'view State',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'admin'
            ]);
        }

        // 4. Assign Permissions to Roles
        // $superAdminRole->syncPermissions(Permission::all());
        $adminRole->syncPermissions(Permission::all());

        // $adminRole->syncPermissions(
        //     Permission::whereIn('name', ['manage users', 'view dashboard'])->get()
        // );

        $userRole->syncPermissions(
            Permission::where('name', 'view dashboard')->first()
        );

        DB::table('model_has_roles')->delete();
        DB::table('model_has_roles')->insert([
            [
                'role_id' => $superAdminRole->id,
                'model_type' => 'App\Models\Admin',
                'model_id' => $superAdmin->id,
            ],
            [
                'role_id' => $adminRole->id,
                'model_type' => 'App\Models\Admin',
                'model_id' => $admin->id,
            ],
            [
                'role_id' => $adminRole->id,
                'model_type' => 'App\Models\Admin',
                'model_id' => $raghunath->id,
            ],
            [
                'role_id' => $userRole->id,
                'model_type' => 'App\Models\Admin',
                'model_id' => $user->id,
            ],
            [
                'role_id' => $userRole->id,
                'model_type' => 'App\Models\Admin',
                'model_id' => $rathod->id,
            ]
        ]);

        $this->call(MasterDataSeeder::class);
        $this->call(TrnHotelsSeeder::class);
        $this->call(PermissionsTableSeeder::class);
        $this->call(SizeSeeder::class);
        $this->call(GlobalItemSeeder::class);
        $this->call(GlobalItemDetailSeeder::class);
        $this->call(DryDaySeeder::class);
        $this->call(SupplierSeeder::class);

    }
}
