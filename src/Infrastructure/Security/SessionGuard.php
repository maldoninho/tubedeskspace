<?php
declare(strict_types=1);

namespace TubeDeskSpace\Infrastructure\Security;

use TubeDeskSpace\Core\Request;

final class SessionGuard
{
    public function __construct(
        private int $idleTimeout = 900,      // 15 min
        private int $absoluteLifetime = 7200, // 2 horas
    ) {}

    public function start(bool $secure = false, string $sameSite = 'strict'): void
    {
        if (session_status() !== PHP_SESSION_NONE) return;

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => ucfirst($sameSite),
        ]);
        session_name('tds_sid');
        session_start();
    }

    public function login(array $user, Request $request): void
    {
        session_regenerate_id(true);
        $_SESSION['user']        = $user;
        $_SESSION['logged_at']   = time();
        $_SESSION['last_active'] = time();
        $_SESSION['fingerprint'] = $this->fingerprint($request);
    }

    public function check(Request $request): bool
    {
        if (empty($_SESSION['user'])) return false;

        $now = time();
        if (($now - ($_SESSION['logged_at']   ?? 0)) > $this->absoluteLifetime) { $this->logout(); return false; }
        if (($now - ($_SESSION['last_active'] ?? 0)) > $this->idleTimeout)      { $this->logout(); return false; }

        if (($_SESSION['fingerprint'] ?? '') !== $this->fingerprint($request)) {
            $this->logout();
            return false;
        }

        $_SESSION['last_active'] = $now;
        return true;
    }

    public function user(): ?array    { return $_SESSION['user'] ?? null; }
    public function id(): ?int        { return $_SESSION['user']['id'] ?? null; }
    public function isAdmin(): bool   { return (($_SESSION['user']['role'] ?? '') === 'admin'); }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
    }

    private function fingerprint(Request $request): string
    {
        return hash('sha256', $request->userAgent() . '|' . $this->ipMask($request->ip()));
    }

    private function ipMask(string $ip): string
    {
        // Máscara /24 IPv4 ou /64 IPv6 (permite rotação de IP leve)
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = explode('.', $ip);
            return "{$parts[0]}.{$parts[1]}.{$parts[2]}.0";
        }
        return substr($ip, 0, 19) . '::';
    }
}
