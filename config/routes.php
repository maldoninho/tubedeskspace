<?php
declare(strict_types=1);

use TubeDeskSpace\Http\Controllers\AuthController;
use TubeDeskSpace\Http\Controllers\DashboardController;
use TubeDeskSpace\Http\Controllers\Admin\ModuleController;

/** @var \TubeDeskSpace\Core\Router $router */

// ── Raiz redireciona para login ──────────────────────────────────────────────
$router->get('/', [AuthController::class, 'redirectRoot']);

// ── Auth ─────────────────────────────────────────────────────────────────────
$router->get('/entrar',       [AuthController::class, 'showLogin']);
$router->post('/entrar',      [AuthController::class, 'login'])->middleware('csrf', 'rate_limit_login');
$router->get('/registrar',    [AuthController::class, 'showRegister']);
$router->post('/registrar',   [AuthController::class, 'register'])->middleware('csrf');
$router->get('/sair',         [AuthController::class, 'logout']);

// ── Google OAuth ─────────────────────────────────────────────────────────────
$router->get('/auth/google',          [AuthController::class, 'googleRedirect']);
$router->get('/auth/google/callback', [AuthController::class, 'googleCallback']);

// ── Área autenticada ─────────────────────────────────────────────────────────
$router->group(['middleware' => ['auth']], function ($router) {
    $router->get('/painel', [DashboardController::class, 'index']);
});

// ── Admin ─────────────────────────────────────────────────────────────────────
$router->group(['prefix' => '/admin', 'middleware' => ['auth', 'admin']], function ($router) {
    $router->get('/modulos',           [ModuleController::class, 'index']);
    $router->post('/modulos/alternar', [ModuleController::class, 'toggle'])->middleware('csrf');
});
