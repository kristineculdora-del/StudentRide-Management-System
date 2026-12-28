<?php
// Copy this file to config.php and set your own database credentials.
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'studentride',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'studentride_admin',
        // Set secure=true when deployed over HTTPS.
        'secure' => false,
    ],
];
