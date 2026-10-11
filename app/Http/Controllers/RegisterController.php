<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        // RegisterRequest skontroluje vstupy pred zavolaním tejto metódy.
        // Uloženie používateľa doplníme po pripojení databázy.
        return response()->json([
            'message' => 'Údaje majú správny formát. Registrácia zatiaľ nie je dostupná; účet nebol vytvorený.',
        ], 503);
    }
}
