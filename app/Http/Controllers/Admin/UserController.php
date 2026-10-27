<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInstructorRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function storeInstructor(StoreInstructorRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
                'role' => Role::Instructor->value,
                'is_active' => true,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Zachytí aj súbežné vytvorenie účtov s rovnakým e-mailom.
            throw ValidationException::withMessages([
                'email' => 'Účet s týmto e-mailom už existuje.',
            ]);
        }

        return response()->json([
            'message' => 'Účet plavčíka/inštruktora bol vytvorený.',
            'user' => $user->only(['id', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active']),
        ], 201);
    }
}
