<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt([...$credentials, 'is_active' => true])) {
            throw ValidationException::withMessages([
                'email' => 'Nesprávny e-mail alebo heslo.',
            ]);
        }

        $request->session()->regenerate();

        return response()->json([
            'message' => 'Prihlásenie bolo úspešné.',
        ]);
    }
}
