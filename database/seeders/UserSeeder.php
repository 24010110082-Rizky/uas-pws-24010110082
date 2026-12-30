<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'password' => 'staff123',
            'role' => 'staff',
        ]);

        User::factory()->create([
            'name' => 'Member',
            'email' => 'member@example.com',
            'password' => 'member123',
            'role' => 'member',
        ]);
    }
}