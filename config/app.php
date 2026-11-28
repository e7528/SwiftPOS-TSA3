<?php
return [
    'name' => env('APP_NAME', 'SwiftPOS'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost:8000'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Manila'),
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_PH',
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => array_filter(explode(',', (string) env('APP_PREVIOUS_KEYS', ''))),
    'maintenance' => ['driver' => 'file', 'store' => 'file'],
    'developer' => env('APP_DEVELOPER', 'Adrien Russel Tan'),
];
