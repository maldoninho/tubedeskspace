<?php
declare(strict_types=1);

namespace TubeDeskSpace\Core;

final class Kernel
{
    public function __construct(
        private Router    $router,
        private Container $container,
    ) {}

    public function handle(Request $request): Response
    {
        $match = $this->router->match($request);

        if ($match === null) {
            $body = $this->render404();
            return Response::html($body, 404);
        }

        $route   = $match['route'];
        $params  = $match['params'];
        $handler = $route->handler;

        $action = function (Request $req) use ($handler, $params) {
            if (is_array($handler)) {
                [$class, $method] = $handler;
                $instance = $this->container->make($class);
                $result   = $instance->{$method}($req, ...array_values($params));
            } else {
                $result = $handler($req, ...array_values($params));
            }
            return $result instanceof Response ? $result : Response::html((string) $result);
        };

        $pipeline = array_reduce(
            array_reverse($route->middleware),
            function ($next, $mwName) {
                return function (Request $req) use ($next, $mwName) {
                    $mw = $this->container->make($mwName);
                    return $mw->handle($req, $next);
                };
            },
            $action
        );

        return $pipeline($request);
    }

    private function render404(): string
    {
        $file = defined('ROOT_PATH')
            ? ROOT_PATH . '/resources/views/errors/404.php'
            : '';

        if (is_file($file)) {
            ob_start();
            require $file;
            return ob_get_clean();
        }

        return '<html lang="pt-BR"><body style="font-family:sans-serif;text-align:center;padding:4rem;background:#171614;color:#cdccca">
                <h1 style="font-size:4rem;color:#4f98a3">404</h1>
                <p>Página não encontrada</p>
                <a href="/" style="color:#4f98a3">← Voltar</a>
                </body></html>';
    }
}
