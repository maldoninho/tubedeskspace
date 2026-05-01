<?php
declare(strict_types=1);

namespace TubeDeskSpace\Http\Middleware;

use TubeDeskSpace\Core\Request;
use TubeDeskSpace\Core\Response;
use TubeDeskSpace\Infrastructure\Security\RateLimiter;

final class RateLimitLoginMiddleware
{
    public function __construct(
        private RateLimiter $limiter,
        private int $maxAttempts = 5,
        private int $decaySeconds = 900,
    ) {}

    public function handle(Request $request, \Closure $next): Response
    {
        $email = (string) ($request->input('email') ?? 'anon');
        $key   = 'login:' . sha1($request->ip() . '|' . strtolower($email));

        if ($this->limiter->tooManyAttempts($key, $this->maxAttempts, $this->decaySeconds)) {
            $wait = $this->limiter->availableIn($key, $this->decaySeconds);
            return Response::html(
                "<h1>429 — Muitas tentativas</h1><p>Aguarde " . ceil($wait/60) . " minuto(s).</p>",
                429
            )->header('Retry-After', (string)$wait);
        }

        $response = $next($request);

        // Só conta tentativa se falhou (401/403/422)
        if (in_array($response instanceof Response ? $response->getStatus() ?? 200 : 200, [401,403,422], true)) {
            $this->limiter->hit($key, $this->decaySeconds);
        }
        return $response;
    }
}
