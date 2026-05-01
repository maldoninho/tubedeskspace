<?php
declare(strict_types=1);

namespace TubeDeskSpace\Infrastructure\Security;

final class CsrfToken
{
    public function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . $this->token() . '">';
    }

    public function verify(?string $token): bool
    {
        if (empty($_SESSION['_csrf']) || empty($token)) return false;
        return hash_equals($_SESSION['_csrf'], $token);
    }

    public function rotate(): void
    {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
}
