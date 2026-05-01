<?php
declare(strict_types=1);

namespace TubeDeskSpace\Support;

final class Env
{
    private static array $loaded = [];
    private static bool $isLoaded = false;

    public static function load(string $path): void
    {
        if (!is_file($path)) return;
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            if (!str_contains($line, '=')) continue;

            [$key, $value] = explode('=', $line, 2);
            $key   = trim($key);
            $value = trim($value);

            // Remove aspas
            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }

            self::$loaded[$key] = $value;
            if (!isset($_ENV[$key]))    $_ENV[$key]    = $value;
            if (!isset($_SERVER[$key])) $_SERVER[$key] = $value;
        }
        self::$isLoaded = true;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::$loaded[$key] ?? $_ENV[$key] ?? $_SERVER[$key] ?? null;
        if ($value === null) return $default;

        return match (strtolower((string)$value)) {
            'true', '(true)'   => true,
            'false', '(false)' => false,
            'null', '(null)'   => null,
            'empty', '(empty)' => '',
            default            => $value,
        };
    }

    public static function all(): array { return self::$loaded; }
}
