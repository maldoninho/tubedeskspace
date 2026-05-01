<?php
declare(strict_types=1);

/**
 * TubeDeskSpace — Front Controller
 * Único ponto de entrada HTTP da aplicação.
 */

define('TDS_START', microtime(true));
define('ROOT_PATH', dirname(__DIR__));

// Autoload
require_once ROOT_PATH . '/src/Core/Autoloader.php';
\TubeDeskSpace\Core\Autoloader::register();

// Helpers globais
require_once ROOT_PATH . '/src/Support/helpers.php';

// Env
\TubeDeskSpace\Support\Env::load(ROOT_PATH . '/.env');

// Error handler conforme ambiente
$debug = env('APP_DEBUG', false);
error_reporting($debug ? E_ALL : 0);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT_PATH . '/storage/logs/php-errors.log');

// Timezone
date_default_timezone_set(env('APP_TIMEZONE', 'America/Sao_Paulo'));

try {
    $app = new \TubeDeskSpace\Core\Application(ROOT_PATH);
    $app->run();
} catch (\Throwable $e) {
    if ($debug) {
        echo '<pre style="background:#0b0d11;color:#fca5a5;padding:2rem;font-family:monospace;font-size:13px">';
        echo "❌ " . htmlspecialchars($e->getMessage()) . "\n\n";
        echo htmlspecialchars($e->getTraceAsString());
        echo '</pre>';
    } else {
        http_response_code(500);
        echo '<h1>Erro interno do servidor</h1>';
        error_log('[' . date('Y-m-d H:i:s') . '] ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
    }
}
