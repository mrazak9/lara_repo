<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AuthDummyUsersSeeder extends Seeder
{
    /**
     * Seed dummy users for manual login testing.
     */
    public function run(): void
    {
        $password = 'password123';

        $users = [
            [
                'name' => 'Super Admin Demo',
                'email' => 'superadmin@example.com',
                'role' => UserRole::SuperAdmin,
            ],
            [
                'name' => 'Admin Perpus Demo',
                'email' => 'adminperpus@example.com',
                'role' => UserRole::AdminPerpus,
            ],
            [
                'name' => 'Editor Demo',
                'email' => 'editor@example.com',
                'role' => UserRole::Editor,
            ],
            [
                'name' => 'Reviewer Demo',
                'email' => 'reviewer@example.com',
                'role' => UserRole::Reviewer,
            ],
            [
                'name' => 'Depositor Demo',
                'email' => 'depositor@example.com',
                'role' => UserRole::Depositor,
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $password,
                    'role' => $user['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}

