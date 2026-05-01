<?php
declare(strict_types=1);

namespace TubeDeskSpace\Core;

final class Autoloader
{
    private static array $prefixes = [];

    public static function register(): void
    {
        self::addNamespace('TubeDeskSpace\\', dirname(__DIR__));
        self::addNamespace('TubeDeskSpace\\Modules\\', dirname(__DIR__, 2) . '/modules');
        spl_autoload_register([self::class, 'load']);
    }

    public static function addNamespace(string $prefix, string $baseDir): void
    {
        self::$prefixes[trim($prefix, '\\') . '\\'] = rtrim($baseDir, '/\\') . '/';
    }

    public static function load(string $class): bool
    {
        foreach (self::$prefixes as $prefix => $baseDir) {
            if (str_starts_with($class, $prefix)) {
                $relative = substr($class, strlen($prefix));
                $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
                if (is_file($file)) {
                    require_once $file;
                    return true;
                }
            }
        }
        return false;
    }
}
