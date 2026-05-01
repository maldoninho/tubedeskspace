<?php
declare(strict_types=1);

namespace TubeDeskSpace\Http\Middleware;

use TubeDeskSpace\Core\Request;
use TubeDeskSpace\Core\Response;
use TubeDeskSpace\Infrastructure\Security\CsrfToken;

final class CsrfMiddleware
{
    public function __construct(private CsrfToken $csrf) {}

    public function handle(Request $request, \Closure $next): Response
    {
        if (in_array($request->method, ['POST','PUT','PATCH','DELETE'], true)) {
            $token = $request->input('_csrf') ?? $request->header('x-csrf-token');
            if (!$this->csrf->verify($token)) {
                return Response::html('<h1>419 — Token inválido</h1>', 419);
            }
        }
        return $next($request);
    }
}
