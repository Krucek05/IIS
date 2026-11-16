<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.login');
    }

    public function register(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'phone' => $data['phone'] ?? null,
            'role' => Role::Customer->value,
            'is_active' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Účet bol úspešne vytvorený.',
            ], 201);
        }

        return redirect()->route('login')->with('success', 'Účet bol úspešne vytvorený. Môžete sa prihlásiť.');
    }
}
