<?php
declare(strict_types=1);

namespace TubeDeskSpace\Http\Middleware;

use TubeDeskSpace\Core\Request;
use TubeDeskSpace\Core\Response;

final class SecurityHeadersMiddleware
{
    public function __construct(private array $csp = []) {}

    public function handle(Request $request, \Closure $next): Response
    {
        $response = $next($request);
        if (!($response instanceof Response)) return $response;

        $response
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('X-XSS-Protection', '1; mode=block')
            ->header('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->header('Permissions-Policy', 'geolocation=(), microphone=(), camera=()')
            ->header('Cross-Origin-Opener-Policy', 'same-origin');

        if (!empty($this->csp)) {
            $response->header('Content-Security-Policy', implode('; ', $this->csp));
        }
        return $response;
    }
}
