<?php
declare(strict_types=1);

return [
    'hasher' => [
        'algo'    => PASSWORD_ARGON2ID,
        'options' => [
            'memory_cost' => 65536,
            'time_cost'   => 4,
            'threads'     => 2,
        ],
    ],
    'encrypter' => [
        'cipher' => 'aes-256-gcm',
    ],
    'session' => [
        'driver'         => env('SESSION_DRIVER', 'database'),
        'lifetime'       => (int) env('SESSION_LIFETIME', 120),
        'idle_timeout'   => (int) env('SESSION_IDLE_TIMEOUT', 15),
        'secure_cookie'  => (bool) env('SESSION_SECURE_COOKIE', false),
        'same_site'      => env('SESSION_SAME_SITE', 'strict'),
        'http_only'      => true,
    ],
    'rate_limit' => [
        'login_attempts' => (int) env('RATE_LIMIT_LOGIN_ATTEMPTS', 5),
        'login_window'   => (int) env('RATE_LIMIT_LOGIN_WINDOW', 900),
        'api_per_minute' => (int) env('RATE_LIMIT_API_PER_MINUTE', 60),
    ],
    'csp' => [
        "default-src 'self'",
        "script-src 'self'",
        "style-src 'self' 'unsafe-inline' https://fonts.bunny.net",
        "font-src 'self' https://fonts.bunny.net",
        "img-src 'self' data:",
        "connect-src 'self'",
        "frame-ancestors 'self'",
        "base-uri 'self'",
        "form-action 'self'",
    ],
];
