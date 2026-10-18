<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => uniqid('user_', true) . '@example.test',
            'password' => 'password',
            'phone' => '+421900123456',
            'role' => 'customer',
            'is_active' => true,
        ];
    }
}
