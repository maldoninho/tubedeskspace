<?php
declare(strict_types=1);

return [
    'name'     => env('APP_NAME', 'Tube Deskspace'),
    'env'      => env('APP_ENV', 'production'),
    'debug'    => (bool) env('APP_DEBUG', false),
    'url'      => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'America/Sao_Paulo'),
    'locale'   => env('APP_LOCALE', 'pt_BR'),
    'key'      => env('APP_KEY', ''),
    'previous_key' => env('APP_PREVIOUS_KEY', ''),
    'pepper'   => env('APP_PEPPER', ''),
];
