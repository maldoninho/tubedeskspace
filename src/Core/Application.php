<?php
declare(strict_types=1);

namespace TubeDeskSpace\Core;

use TubeDeskSpace\Support\Env;
use TubeDeskSpace\Support\Config;
use TubeDeskSpace\Support\Logger;
use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Security\Hasher;
use TubeDeskSpace\Infrastructure\Security\Encrypter;
use TubeDeskSpace\Infrastructure\Security\CsrfToken;
use TubeDeskSpace\Infrastructure\Security\RateLimiter;
use TubeDeskSpace\Infrastructure\Security\SessionGuard;
use TubeDeskSpace\Http\Middleware\CsrfMiddleware;
use TubeDeskSpace\Http\Middleware\AuthMiddleware;
use TubeDeskSpace\Http\Middleware\AdminMiddleware;
use TubeDeskSpace\Http\Middleware\RateLimitLoginMiddleware;
use TubeDeskSpace\Http\Middleware\SecurityHeadersMiddleware;

final class Application
{
    private Container $container;
    private Router $router;

    public function __construct(private string $rootPath)
    {
        $this->container = new Container();
        $this->router    = new Router();

        Config::load($rootPath . '/config');
        Connection::configure(Config::get('database.connections.mysql'));

        $this->registerBindings();
        $this->startSession();
    }

    public function run(): void
    {
        $this->registerRoutes();
        $this->loadModules();

        $request  = Request::capture();
        $kernel   = new Kernel($this->router, $this->container);
        $response = $kernel->handle($request);

        // Aplica headers de segurança globais em toda resposta
        $headers = $this->container->make(SecurityHeadersMiddleware::class);
        $response = $headers->handle($request, fn() => $response);

        $response->send();
    }

    private function registerBindings(): void
    {
        $c = $this->container;

        $c->instance(self::class, $this);
        $c->instance(Container::class, $c);
        $c->instance(Router::class, $this->router);

        // Security
        $c->singleton(Hasher::class, fn() => new Hasher(Config::get('app.pepper', '')));
        $c->singleton(Encrypter::class, fn() => new Encrypter(Config::get('app.key')));
        $c->singleton(CsrfToken::class, fn() => new CsrfToken());
        $c->singleton(RateLimiter::class, fn() => new RateLimiter($this->rootPath . '/storage/cache'));
        $c->singleton(SessionGuard::class, fn() => new SessionGuard(
            idleTimeout:      (int) Config::get('security.session.idle_timeout', 15) * 60,
            absoluteLifetime: (int) Config::get('security.session.lifetime', 120) * 60,
        ));
        $c->singleton(Logger::class, fn() => new Logger($this->rootPath . '/storage/logs'));

        // Middlewares (alias por nome curto)
        $c->singleton('csrf',             fn(Container $c) => new CsrfMiddleware($c->make(CsrfToken::class)));
        $c->singleton('auth',             fn(Container $c) => new AuthMiddleware($c->make(SessionGuard::class)));
        $c->singleton('admin',            fn(Container $c) => new AdminMiddleware($c->make(SessionGuard::class)));
        $c->singleton('rate_limit_login', fn(Container $c) => new RateLimitLoginMiddleware(
            $c->make(RateLimiter::class),
            (int) Config::get('security.rate_limit.login_attempts', 5),
            (int) Config::get('security.rate_limit.login_window', 900),
        ));
        $c->singleton(SecurityHeadersMiddleware::class, fn() => new SecurityHeadersMiddleware(
            Config::get('security.csp', [])
        ));
    }

    private function startSession(): void
    {
        /** @var SessionGuard $guard */
        $guard = $this->container->make(SessionGuard::class);
        $guard->start(
            secure:   (bool) Config::get('security.session.secure_cookie', false),
            sameSite: (string) Config::get('security.session.same_site', 'strict'),
        );
    }

    private function registerRoutes(): void
    {
        $file = $this->rootPath . '/config/routes.php';
        if (is_file($file)) {
            (function () use ($file) {
                $router = $this->router;
                require $file;
            })->call($this);
        }
    }

    private function loadModules(): void
    {
        $dir = $this->rootPath . '/modules';
        if (!is_dir($dir)) return;
        foreach (glob($dir . '/*/module.json') as $json) {
            $data = json_decode(file_get_contents($json), true);
            if (!$data) continue;
            try {
                $row = Connection::fetch('SELECT status FROM modules WHERE module_id = ?', [$data['id']]);
                $status = $row['status'] ?? ($data['status'] ?? 'inactive');
            } catch (\Throwable) {
                $status = $data['status'] ?? 'inactive';
            }
            if ($status !== 'active') continue;

            $routes = dirname($json) . '/routes.php';
            if (is_file($routes)) {
                (function () use ($routes) {
                    $router = $this->router;
                    require $routes;
                })->call($this);
            }
        }
    }

    public function container(): Container { return $this->container; }
    public function router(): Router       { return $this->router; }
    public function rootPath(): string     { return $this->rootPath; }
}
