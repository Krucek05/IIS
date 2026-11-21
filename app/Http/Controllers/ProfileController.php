<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        unset($data['password_confirmation']);

        if (empty($data['password'])) {
            unset($data['password']);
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
                'message' => 'Profil bol aktualizovaný.',
                'user' => $user->only(['id', 'first_name', 'last_name', 'email', 'phone', 'role', 'is_active']),
            ]);
        }

        return redirect()->back()->with('success', 'Profil bol aktualizovaný.');
    }
}
