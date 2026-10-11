<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        // LoginRequest skontroluje vstupy pred zavolaním tejto metódy.
        // Overenie účtu a vytvorenie session doplníme po pripojení databázy.
        return response()->json([
            'message' => 'Údaje majú správny formát. Prihlásenie zatiaľ nie je dostupné.',
        ], 503);
    }
}
