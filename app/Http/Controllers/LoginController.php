<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt([...$credentials, 'is_active' => true])) {
            throw ValidationException::withMessages([
                'email' => 'Nesprávny e-mail alebo heslo.',
            ]);
        }

        $request->session()->regenerate();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Prihlásenie bolo úspešné.',
            ]);
        }

        $defaultRedirect = match ($request->user()?->role) {
            'admin' => route('admin.users.index'),
            'instructor' => route('instructor.overview'),
            'customer' => route('customer.history'),
            default => route('overview'),
        };

        return redirect()->intended($defaultRedirect)->with('success', 'Prihlásenie bolo úspešné.');
    }
}
