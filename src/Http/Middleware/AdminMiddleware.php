<?php
declare(strict_types=1);

namespace TubeDeskSpace\Http\Middleware;

use TubeDeskSpace\Core\Request;
use TubeDeskSpace\Core\Response;
use TubeDeskSpace\Infrastructure\Security\SessionGuard;

final class AdminMiddleware
{
    public function __construct(private SessionGuard $guard) {}

    public function handle(Request $request, \Closure $next): Response
    {
        if (!$this->guard->isAdmin()) {
            return Response::html('<h1>403 — Acesso negado</h1>', 403);
        }
        return $next($request);
    }
}
