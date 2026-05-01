<?php
declare(strict_types=1);

namespace TubeDeskSpace\Core;

final class Router
{
    private array $routes = [];
    private array $groupStack = [];

    public function get(string $path, array|\Closure $handler): Route
    {
        return $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, array|\Closure $handler): Route
    {
        return $this->addRoute('POST', $path, $handler);
    }

    public function group(array $attrs, \Closure $callback): void
    {
        $this->groupStack[] = $attrs;
        $callback($this);
        array_pop($this->groupStack);
    }

    private function addRoute(string $method, string $path, array|\Closure $handler): Route
    {
        $prefix = '';
        $middleware = [];
        foreach ($this->groupStack as $g) {
            $prefix .= $g['prefix'] ?? '';
            $middleware = array_merge($middleware, $g['middleware'] ?? []);
        }
        $route = new Route($method, $prefix . $path, $handler, $middleware);
        $this->routes[] = $route;
        return $route;
    }

    public function match(Request $request): ?array
    {
        foreach ($this->routes as $route) {
            if ($route->method !== $request->method) continue;
            $pattern = '#^' . preg_replace('#\{([a-z_][a-z0-9_]*)\}#i', '(?P<$1>[^/]+)', $route->path) . '$#';
            if (preg_match($pattern, $request->uri, $m)) {
                $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                return ['route' => $route, 'params' => $params];
            }
        }
        return null;
    }
}

final class Route
{
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly mixed $handler,
        public array $middleware = [],
    ) {}

    public function middleware(string ...$names): self
    {
        $this->middleware = array_merge($this->middleware, $names);
        return $this;
    }
}
