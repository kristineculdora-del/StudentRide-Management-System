<?php
declare(strict_types=1);
// Shared server-side gate for every administrator page.
$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    echo 'StudentRide database is not configured. Create backend/config/config.php first.';
    exit;
}
$config = require $configFile;
$sessionConfig = $config['session'] ?? [];
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name($sessionConfig['name'] ?? 'studentride_admin');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => (bool)($sessionConfig['secure'] ?? false),
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
if (empty($_SESSION['admin_id'])) {
    header('Location: admin-login.php', true, 302);
    exit;
}
