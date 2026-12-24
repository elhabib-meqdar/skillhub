<?php
$dsn = 'mysql:host=mysql;port=3306;dbname=skillhub_db;charset=utf8mb4';

$user = 'root';
$password = '2000';

try {
    $connect = new PDO($dsn, $user, $password);

    $connect->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $connect->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

