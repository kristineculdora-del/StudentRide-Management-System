<?php
declare(strict_types=1);
$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) { http_response_code(500); exit('StudentRide database is not configured.'); }
$config = require $configFile; $sc=$config['session']??[];
if(session_status()!==PHP_SESSION_ACTIVE){session_name($sc['name']??'studentride_admin');session_set_cookie_params(['httponly'=>true,'secure'=>(bool)($sc['secure']??false),'samesite'=>'Lax','path'=>'/']);session_start();}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
if(empty($_SESSION['student_account_id'])){header('Location: login.php',true,302);exit;}
