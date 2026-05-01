<?php
declare(strict_types=1);

namespace TubeDeskSpace\Infrastructure\Security;

final class Hasher
{
    public function __construct(
        private string $pepper = '',
        private array $options = [
            'memory_cost' => 65536,
            'time_cost'   => 4,
            'threads'     => 2,
        ],
    ) {}

    public function hash(string $password): string
    {
        return password_hash($this->pepperize($password), PASSWORD_ARGON2ID, $this->options);
    }

    public function verify(string $password, string $hash): bool
    {
        return password_verify($this->pepperize($password), $hash);
    }

    public function needsRehash(string $hash): bool
    {
        return password_needs_rehash($hash, PASSWORD_ARGON2ID, $this->options);
    }

    private function pepperize(string $password): string
    {
        return hash_hmac('sha256', $password, $this->pepper);
    }
}
