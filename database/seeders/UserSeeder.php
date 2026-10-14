<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@example.test',
                'first_name' => 'Alex',
                'last_name' => 'Admin',
                'password' => 'local-demo-password',
                'role' => 'admin',
            ],
            [
                'email' => 'instructor@example.test',
                'first_name' => 'Robin',
                'last_name' => 'Instructor',
                'password' => 'local-demo-password',
                'role' => 'instructor',
            ],
            [
                'email' => 'customer@example.test',
                'first_name' => 'Sam',
                'last_name' => 'Customer',
                'password' => 'local-demo-password',
                'role' => 'customer',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'password' => $user['password'],
                    'role' => $user['role'],
                    'is_active' => true,
                ]
            );
        }
    }
}
