<?php

return [
    'driver' => env('SESSION_DRIVER', 'file'),
    'lifetime' => (int) env('SESSION_LIFETIME', 20),
    'expire_on_close' => false,
    'http_only' => true,
    'same_site' => 'lax',
];
