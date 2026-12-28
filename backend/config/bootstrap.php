<?php
declare(strict_types=1);
$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Backend is not configured. Copy config.example.php to config.php and enter database settings.']);
    exit;
}
$config = require $configFile;
$db = $config['db'];
$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $db['host'], $db['port'] ?? 3306, $db['database'], $db['charset'] ?? 'utf8mb4');
try {
    $pdo = new PDO($dsn, $db['username'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Database connection failed. Check backend/config/config.php and ensure MySQL is running.']);
    exit;
}
$session = $config['session'] ?? [];
session_name($session['name'] ?? 'studentride_admin');
session_set_cookie_params(['httponly'=>true, 'secure'=>(bool)($session['secure'] ?? false), 'samesite'=>'Lax', 'path'=>'/']);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
ini_set('display_errors','0');
set_exception_handler(function(Throwable $e): void { if(!headers_sent()){http_response_code(500);header('Content-Type: application/json; charset=utf-8');} error_log('StudentRide API exception: '.$e->getMessage()); echo json_encode(['error'=>'A server error occurred. Check the PHP/Apache error log for details.']); exit; });
function respond(array $data, int $status=200): never { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function body(): array { $v=json_decode(file_get_contents('php://input'), true); return is_array($v)?$v:$_POST; }
function require_admin(): array { if (empty($_SESSION['admin_id'])) respond(['error'=>'Unauthenticated'],401); return ['id'=>(int)$_SESSION['admin_id'],'name'=>$_SESSION['admin_name'],'email'=>$_SESSION['admin_email']]; }
function audit(PDO $pdo, int $adminId, string $action, string $entity, ?int $entityId=null): void { $s=$pdo->prepare('INSERT INTO audit_logs(admin_id,action,entity,entity_id) VALUES(?,?,?,?)'); $s->execute([$adminId,$action,$entity,$entityId]); }
