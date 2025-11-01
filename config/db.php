<?php
// Ajuste essas credenciais conforme seu ambiente local
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'php_user_system');
define('DB_USER', 'anderson');
define('DB_PASS', '12345');

try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('DB Connection failed: ' . $e->getMessage());
}
