<?php
require_once __DIR__ . '/../config/bootstrap.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI only\n"); }
$name=trim($argv[1]??'');$email=strtolower(trim($argv[2]??''));$password=$argv[3]??'';
if(!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<10){fwrite(STDERR,"Usage: php backend/bin/create-admin.php \"Full Name\" email password (min 10 chars)\n");exit(1);}
$q=$pdo->prepare('INSERT INTO admins(full_name,email,password_hash,role) VALUES(?,?,?,?)');$q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),'super_admin']);echo "Admin account created: $email\n";
