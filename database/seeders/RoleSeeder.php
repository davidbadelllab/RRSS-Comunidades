<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Full access to all features'
            ],
            [
                'name' => 'Editor',
                'slug' => 'editor',
                'description' => 'Can edit and manage content'
            ],
            [
                'name' => 'Member',
                'slug' => 'member',
                'description' => 'Regular member access'
            ],
            [
                'name' => 'User',
                'slug' => 'user',
                'description' => 'Basic user access'
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
