<?php
declare(strict_types=1);

use TubeDeskSpace\Support\Env;
use TubeDeskSpace\Support\Config;

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed {
        return Env::get($key, $default);
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed {
        return Config::get($key, $default);
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string {
        return rtrim(defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 2), '/')
             . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('storage_path')) {
    function storage_path(string $path = ''): string {
        return base_path('storage' . ($path ? '/' . ltrim($path, '/') : ''));
    }
}

if (!function_exists('resource_path')) {
    function resource_path(string $path = ''): string {
        return base_path('resources' . ($path ? '/' . ltrim($path, '/') : ''));
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string {
        return rtrim(env('APP_URL', ''), '/') . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('view')) {
    function view(string $template, array $data = []): string {
        $file = resource_path('views/' . str_replace('.', '/', $template) . '.php');
        if (!is_file($file)) throw new RuntimeException("View não encontrada: {$template}");
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return ob_get_clean();
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url, int $status = 302): \TubeDeskSpace\Core\Response {
        return \TubeDeskSpace\Core\Response::redirect($url, $status);
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed {
        return $_SESSION['_old'][$key] ?? $default;
    }
}

if (!function_exists('str_random')) {
    function str_random(int $length = 32): string {
        return bin2hex(random_bytes((int)ceil($length / 2)));
    }
}
