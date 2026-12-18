<?php
$host = '127.0.0.1';
$port = 3306;
$database = 'Gestion d’une école de langue';
$user = 'root';
$pass = '';

$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

try {
    $db = new PDO($dsn, $user, $pass);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Connexion MySQL impossible. Vérifiez le serveur MySQL et les paramètres de db.php.');
}
