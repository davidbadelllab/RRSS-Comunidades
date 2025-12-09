<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CommunitySeeder::class,
        ]);

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'username' => 'admin',
            'password' => Hash::make('password')
        ]);

        $admin->assignRole('admin');

        // Create member user
        $member = User::create([
            'name' => 'Member User',
            'email' => 'member@example.com',
            'username' => 'Member',
            'password' => Hash::make('password')
        ]);

        $member->assignRole('member');
    }
}
