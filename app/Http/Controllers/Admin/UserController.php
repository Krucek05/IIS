<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInstructorRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()
            ->select(['id', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active'])
            ->orderBy('id');

        if ($request->filled('role')) {
            $query->where('role', (string) $request->query('role'));
        }

        return response()->json([
            'users' => $query->get(),
        ]);
    }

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

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $data = $request->validated();
        $currentAdmin = $request->user();

        if ($currentAdmin->is($user)) {
            if (array_key_exists('is_active', $data) && ! $data['is_active']) {
                throw ValidationException::withMessages([
                    'is_active' => 'Nemôžeš deaktivovať vlastný účet.',
                ]);
            }

            if (array_key_exists('role', $data) && $data['role'] !== Role::Admin->value) {
                throw ValidationException::withMessages([
                    'role' => 'Nemôžeš si odobrať rolu administrátora.',
                ]);
            }
        }

        try {
            $user->update($data);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'email' => 'Účet s týmto e-mailom už existuje.',
            ]);
        }

        return response()->json([
            'message' => 'Účet používateľa bol aktualizovaný.',
            'user' => $user->only(['id', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active']),
        ]);
    }
}
