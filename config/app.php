<?php

// Ostatné nastavenia doplní Laravel svojimi predvolenými hodnotami.
return [
    'name' => env('APP_NAME', 'IIS Kúpalisko'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost:8000'),
    'key' => env('APP_KEY'),
    'locale' => 'sk',
    'fallback_locale' => 'en',
    'timezone' => 'Europe/Bratislava',
];
