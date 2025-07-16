<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $superAdmin = User::create([
            'name' => 'SuperAdmin',
            'email' => 'superadmin@xsize.com',
            'password' => Hash::make('1234'),
            'parent_id' => 1,
            'role' => 'superAdmin',
        ]);

        // Create Admin under SuperAdmin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@xsize.com',
            'password' => Hash::make('1234'),
            'parent_id' => 1,
            'role' => 'admin',
        ]);
        // $superAdmin = User::create([
        //     'name' => 'SuperAdmin',
        //     'email' => 'superadmin@xsize.com',
        //     'password' => Hash::make('1234'),
        //     'role' => 'superAdmin',
        // ]);

        // Create User under Admin
        $user = User::create([
            'name' => 'User',
            'email' => 'user@xsize.com',
            'password' => Hash::make('1234'),
            'parent_id' => 1,
            'role' => 'user',
        ]);

        $user = User::create([
            'name' => 'User2',
            'email' => 'user2@xsize.com',
            'password' => Hash::make('1234'),
            'parent_id' => 1,
            'role' => 'user',
        ]);
    }
}
