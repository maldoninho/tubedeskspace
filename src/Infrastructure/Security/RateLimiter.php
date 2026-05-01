<?php
declare(strict_types=1);

namespace TubeDeskSpace\Infrastructure\Security;

final class RateLimiter
{
    public function __construct(private string $storagePath) {}

    public function hit(string $key, int $decaySeconds): int
    {
        $file    = $this->file($key);
        $data    = $this->read($file);
        $now     = time();
        $data    = array_filter($data, fn($t) => $t > ($now - $decaySeconds));
        $data[]  = $now;
        $this->write($file, $data);
        return count($data);
    }

    public function attempts(string $key, int $decaySeconds): int
    {
        $data = $this->read($this->file($key));
        $now  = time();
        return count(array_filter($data, fn($t) => $t > ($now - $decaySeconds)));
    }

    public function tooManyAttempts(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        return $this->attempts($key, $decaySeconds) >= $maxAttempts;
    }

    public function clear(string $key): void
    {
        $file = $this->file($key);
        if (is_file($file)) @unlink($file);
    }

    public function availableIn(string $key, int $decaySeconds): int
    {
        $data = $this->read($this->file($key));
        if (empty($data)) return 0;
        $oldest = min($data);
        return max(0, ($oldest + $decaySeconds) - time());
    }

    private function file(string $key): string
    {
        return rtrim($this->storagePath, '/') . '/rate_' . sha1($key) . '.json';
    }

    private function read(string $file): array
    {
        if (!is_file($file)) return [];
        $raw = @file_get_contents($file);
        $data = json_decode($raw ?: '[]', true);
        return is_array($data) ? $data : [];
    }

    private function write(string $file, array $data): void
    {
        if (!is_dir(dirname($file))) @mkdir(dirname($file), 0755, true);
        @file_put_contents($file, json_encode(array_values($data)), LOCK_EX);
    }
}
