<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        unset($data['password_confirmation']);

        try {
            $user->update($data);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'email' => 'Účet s týmto e-mailom už existuje.',
            ]);
        }

        return response()->json([
            'message' => 'Profil bol aktualizovaný.',
            'user' => $user->only(['id', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active']),
        ]);
    }
}
