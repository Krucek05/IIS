<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => Role::Customer->value,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Účet bol úspešne vytvorený.',
        ], 201);
    }
}
