<?php
$db = getenv('MYSQL_DATABASE');
$user = getenv('DB_USER');
$password = getenv('MYSQL_ROOT_PASSWORD');
$host = getenv('DB_HOST');

try {
    $conex = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $password
    );
    $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conex->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion a la base de donnees.");
}
