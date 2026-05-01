<?php
// Router para servidor built-in PHP
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Debug: loga cada requisição
error_log("[ROUTER] {$_SERVER['REQUEST_METHOD']} {$uri}");

// Arquivo estático em public/?
$publicFile = __DIR__ . '/public' . $uri;
if ($uri !== '/' && is_file($publicFile)) {
    // Define content-type correto
    $ext = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
    $mime = match($ext) {
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'png'  => 'image/png',
        'jpg','jpeg' => 'image/jpeg',
        'svg'  => 'image/svg+xml',
        'webp' => 'image/webp',
        'woff2'=> 'font/woff2',
        'ico'  => 'image/x-icon',
        default => null,
    };
    if ($mime) header("Content-Type: {$mime}");
    readfile($publicFile);
    return true;
}

// Tudo mais vai pro front controller
require __DIR__ . '/public/index.php';
