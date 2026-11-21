<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInstructorRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = User::query()
            ->select(['id', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active'])
            ->orderBy('id');

        if ($request->filled('role')) {
            $query->where('role', (string) $request->query('role'));
        }

        $users = $query->get();

        if ($request->wantsJson()) {
            return response()->json([
                'users' => $users,
            ]);
        }

    $editingUser = $request->filled('edit')
        ? $users->firstWhere('id', (int) $request->query('edit'))
        : null;

        return view('admin.users', [
            'users' => $users,
            'editingUser' => $editingUser,
        ]);
    }

    public function storeInstructor(StoreInstructorRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        try {
            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
                'role' => $data['role'] ?? Role::Instructor->value,
                'is_active' => $data['is_active'] ?? true,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Zachytí aj súbežné vytvorenie účtov s rovnakým e-mailom.
            throw ValidationException::withMessages([
                'email' => 'Účet s týmto e-mailom už existuje.',
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Účet plavčíka/inštruktora bol vytvorený.',
                'user' => $user->only(['id', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active']),
            ], 201);
        }

        return redirect()->route('admin.users.index')->with('success', 'Účet používateľa bol vytvorený.');
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $currentAdmin = $request->user();

        unset($data['password_confirmation']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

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

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Účet používateľa bol aktualizovaný.',
                'user' => $user->only(['id', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active']),
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'Účet používateľa bol aktualizovaný.');
    }
}
