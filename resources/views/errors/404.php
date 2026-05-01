<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Página não encontrada</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <style>
        body{min-height:100dvh;display:flex;align-items:center;justify-content:center;background:var(--color-bg);font-family:var(--font-body,'Inter',sans-serif)}
        .error-wrap{text-align:center;padding:var(--space-8)}
        .error-code{font-size:clamp(4rem,10vw,8rem);font-weight:800;color:var(--color-primary);line-height:1;margin-bottom:var(--space-4);opacity:.8}
        .error-title{font-size:var(--text-xl);font-weight:700;color:var(--color-text);margin-bottom:var(--space-3)}
        .error-msg{font-size:var(--text-base);color:var(--color-text-muted);margin-bottom:var(--space-8);max-width:40ch;margin-inline:auto}
        .btn-home{display:inline-flex;align-items:center;gap:var(--space-2);padding:var(--space-3) var(--space-6);background:var(--color-primary);color:#fff;border-radius:var(--radius-md);font-size:var(--text-sm);font-weight:600;text-decoration:none;transition:background .18s}
        .btn-home:hover{background:var(--color-primary-hover)}
    </style>
</head>
<body>
<div class="error-wrap">
    <div class="error-code">404</div>
    <h1 class="error-title">Página não encontrada</h1>
    <p class="error-msg">A página que você procura não existe ou foi movida.</p>
    <a href="<?= url('/') ?>" class="btn-home">← Voltar ao início</a>
</div>
</body>
</html>
