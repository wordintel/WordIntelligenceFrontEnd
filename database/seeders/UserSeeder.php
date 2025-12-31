<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'is_admin' => true,
        ]);

        // Create Regular User
        User::create([
            'name' => 'Regular User',
            'email' => 'user@user.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'is_admin' => false,
        ]);

        // Create additional users for comments
        User::create([
            'name' => 'Oluwarotimi',
            'email' => 'oluwarotimi@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'Blessing',
            'email' => 'blessing@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'David',
            'email' => 'david@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'is_admin' => false,
        ]);

        $this->command->info('✅ Users seeded successfully!');
    }
}
