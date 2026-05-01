<?php
declare(strict_types=1);

namespace TubeDeskSpace\Http\Middleware;

use TubeDeskSpace\Core\Request;
use TubeDeskSpace\Core\Response;
use TubeDeskSpace\Infrastructure\Security\SessionGuard;

final class AuthMiddleware
{
    public function __construct(private SessionGuard $guard) {}

    public function handle(Request $request, \Closure $next): Response
    {
        if (!$this->guard->check($request)) {
            return Response::redirect(url('/entrar'));
        }
        return $next($request);
    }
}
