<?php
declare(strict_types=1);

define('BASE_PATH', __DIR__);
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_URL', $base);

require BASE_PATH . '/app/core/helpers.php';

spl_autoload_register(function (string $class): void {
    foreach (['core', 'controllers', 'models'] as $dir) {
        $file = BASE_PATH . "/app/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}

$router = new Router();
require BASE_PATH . '/app/routes.php';

try {
    $router->dispatch('/' . trim($path, '/'));
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h1>Database belum siap</h1><p>Import <code>database/lattea.sql</code> lalu cek pengaturan di <code>app/config.php</code>.</p>';
}
