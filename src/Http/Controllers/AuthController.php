<?php
declare(strict_types=1);

namespace TubeDeskSpace\Http\Controllers;

use TubeDeskSpace\Core\Request;
use TubeDeskSpace\Core\Response;
use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Security\Hasher;
use TubeDeskSpace\Infrastructure\Security\SessionGuard;
use TubeDeskSpace\Infrastructure\Security\CsrfToken;
use TubeDeskSpace\Support\Config;

final class AuthController
{
    public function __construct(
        private Hasher       $hasher,
        private SessionGuard $guard,
        private CsrfToken    $csrf,
    ) {}

    // ── Raiz → redireciona ────────────────────────────────────────────────────
    public function redirectRoot(Request $request): Response
    {
        if ($this->guard->check($request)) {
            return Response::redirect(url('/painel'));
        }
        return Response::redirect(url('/entrar'));
    }

    // ── GET /entrar ───────────────────────────────────────────────────────────
    public function showLogin(Request $request): Response
    {
        if ($this->guard->check($request)) {
            return Response::redirect(url('/painel'));
        }
        return Response::html(view('auth.login', [
            'csrf'    => $this->csrf,
            'error'   => $this->flash('error'),
            'success' => $this->flash('success'),
        ]));
    }

    // ── POST /entrar ──────────────────────────────────────────────────────────
    public function login(Request $request): Response
    {
        $email      = strtolower(trim((string) $request->input('email', '')));
        $password   = (string) $request->input('password', '');
        $remember   = (bool)   $request->input('remember', false);

        if ($email === '' || $password === '') {
            $this->setFlash('error', 'Preencha e-mail e senha.');
            return Response::redirect(url('/entrar'));
        }

        $user = Connection::fetch(
            'SELECT * FROM users WHERE email = ? AND active = 1 LIMIT 1',
            [$email]
        );

        if (!$user || !$this->hasher->verify($password, $user['password'])) {
            $this->setFlash('error', 'E-mail ou senha incorretos.');
            // Retorna 401 para o middleware de rate-limit contabilizar
            return Response::html('', 401)->header('Location', url('/entrar'));
        }

        // Rehash se necessário
        if ($this->hasher->needsRehash($user['password'])) {
            Connection::execute(
                'UPDATE users SET password = ? WHERE id = ?',
                [$this->hasher->hash($password), $user['id']]
            );
        }

        Connection::execute(
            'UPDATE users SET last_login_at = NOW() WHERE id = ?',
            [$user['id']]
        );

        $this->guard->login([
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ], $request);

        // Lembrar de mim — cookie de 30 dias
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            Connection::execute(
                'UPDATE users SET remember_token = ? WHERE id = ?',
                [$token, $user['id']]
            );
            setcookie('_remember', $token, [
                'expires'  => time() + 86400 * 30,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
        }

        $this->csrf->rotate();
        return Response::redirect(url('/painel'));
    }

    // ── GET /registrar ────────────────────────────────────────────────────────
    public function showRegister(Request $request): Response
    {
        if ($this->guard->check($request)) {
            return Response::redirect(url('/painel'));
        }
        return Response::html(view('auth.register', [
            'csrf'  => $this->csrf,
            'error' => $this->flash('error'),
            'old'   => $_SESSION['_old'] ?? [],
        ]));
    }

    // ── POST /registrar ───────────────────────────────────────────────────────
    public function register(Request $request): Response
    {
        $name     = trim((string) $request->input('name', ''));
        $email    = strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');
        $confirm  = (string) $request->input('password_confirmation', '');

        $_SESSION['_old'] = ['name' => $name, 'email' => $email];

        if ($name === '' || $email === '' || $password === '') {
            $this->setFlash('error', 'Preencha todos os campos.');
            return Response::redirect(url('/registrar'));
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'E-mail inválido.');
            return Response::redirect(url('/registrar'));
        }

        if (strlen($password) < 8) {
            $this->setFlash('error', 'A senha precisa ter no mínimo 8 caracteres.');
            return Response::redirect(url('/registrar'));
        }

        if ($password !== $confirm) {
            $this->setFlash('error', 'As senhas não conferem.');
            return Response::redirect(url('/registrar'));
        }

        $exists = Connection::fetch(
            'SELECT id FROM users WHERE email = ? LIMIT 1',
            [$email]
        );

        if ($exists) {
            $this->setFlash('error', 'Este e-mail já está cadastrado.');
            return Response::redirect(url('/registrar'));
        }

        Connection::execute(
            'INSERT INTO users (name, email, password, role, active, created_at, updated_at)
             VALUES (?, ?, ?, "user", 1, NOW(), NOW())',
            [$name, $email, $this->hasher->hash($password)]
        );

        unset($_SESSION['_old']);
        $this->setFlash('success', 'Conta criada! Faça login para continuar.');
        return Response::redirect(url('/entrar'));
    }

    // ── GET /sair ─────────────────────────────────────────────────────────────
    public function logout(Request $request): Response
    {
        setcookie('_remember', '', time() - 3600, '/');
        $this->guard->logout();
        return Response::redirect(url('/entrar'));
    }

    // ── Google OAuth ──────────────────────────────────────────────────────────
    public function googleRedirect(Request $request): Response
    {
        $clientId    = env('GOOGLE_CLIENT_ID', '');
        $redirectUri = url('/auth/google/callback');

        if ($clientId === '') {
            $this->setFlash('error', 'Login com Google não configurado. Configure GOOGLE_CLIENT_ID no .env');
            return Response::redirect(url('/entrar'));
        }

        $state = bin2hex(random_bytes(16));
        $_SESSION['_oauth_state'] = $state;

        $params = http_build_query([
            'client_id'     => $clientId,
            'redirect_uri'  => $redirectUri,
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);

        return Response::redirect(
            'https://accounts.google.com/o/oauth2/v2/auth?' . $params
        );
    }

    public function googleCallback(Request $request): Response
    {
        $code  = (string) $request->input('code', '');
        $state = (string) $request->input('state', '');

        if ($state !== ($_SESSION['_oauth_state'] ?? '')) {
            $this->setFlash('error', 'Estado OAuth inválido. Tente novamente.');
            return Response::redirect(url('/entrar'));
        }
        unset($_SESSION['_oauth_state']);

        $clientId     = env('GOOGLE_CLIENT_ID', '');
        $clientSecret = env('GOOGLE_CLIENT_SECRET', '');
        $redirectUri  = url('/auth/google/callback');

        // Troca code por token
        $tokenResponse = $this->httpPost('https://oauth2.googleapis.com/token', [
            'code'          => $code,
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri'  => $redirectUri,
            'grant_type'    => 'authorization_code',
        ]);

        if (!isset($tokenResponse['access_token'])) {
            $this->setFlash('error', 'Falha ao autenticar com Google.');
            return Response::redirect(url('/entrar'));
        }

        // Busca dados do usuário
        $userInfo = $this->httpGet(
            'https://www.googleapis.com/oauth2/v3/userinfo',
            $tokenResponse['access_token']
        );

        if (empty($userInfo['email'])) {
            $this->setFlash('error', 'Não foi possível obter e-mail do Google.');
            return Response::redirect(url('/entrar'));
        }

        $email  = strtolower($userInfo['email']);
        $name   = $userInfo['name'] ?? $email;
        $avatar = $userInfo['picture'] ?? null;

        // Upsert do usuário
        $user = Connection::fetch(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            [$email]
        );

        if (!$user) {
            Connection::execute(
                'INSERT INTO users (name, email, password, role, active, avatar, created_at, updated_at)
                 VALUES (?, ?, ?, "user", 1, ?, NOW(), NOW())',
                [$name, $email, '', $avatar]
            );
            $user = Connection::fetch(
                'SELECT * FROM users WHERE email = ? LIMIT 1',
                [$email]
            );
        } else {
            Connection::execute(
                'UPDATE users SET last_login_at = NOW(), avatar = COALESCE(?, avatar) WHERE id = ?',
                [$avatar, $user['id']]
            );
        }

        if (!$user || !$user['active']) {
            $this->setFlash('error', 'Sua conta está inativa.');
            return Response::redirect(url('/entrar'));
        }

        $this->guard->login([
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ], $request);

        $this->csrf->rotate();
        return Response::redirect(url('/painel'));
    }

    // ── Helpers ───────────────────────────────────────────────────────────────
    private function setFlash(string $key, string $value): void
    {
        $_SESSION['_flash_' . $key] = $value;
    }

    private function flash(string $key): ?string
    {
        $value = $_SESSION['_flash_' . $key] ?? null;
        unset($_SESSION['_flash_' . $key]);
        return $value;
    }

    private function httpPost(string $url, array $data): array
    {
        $ctx = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query($data),
            'timeout' => 10,
        ]]);
        $raw = @file_get_contents($url, false, $ctx);
        return $raw ? (json_decode($raw, true) ?? []) : [];
    }

    private function httpGet(string $url, string $token): array
    {
        $ctx = stream_context_create(['http' => [
            'method'  => 'GET',
            'header'  => 'Authorization: Bearer ' . $token,
            'timeout' => 10,
        ]]);
        $raw = @file_get_contents($url, false, $ctx);
        return $raw ? (json_decode($raw, true) ?? []) : [];
    }
}
