<?php
$port = (int) (getenv('DB_PORT') ?: 3306);
$dsn = "mysql:host=127.0.0.1;port=$port;dbname=classe;charset=utf8mb4";
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Connexion indisponible.');
}
