<?php
/**
 * Conexión PDO global (utilidad / pruebas).
 * Cada app (panel y web) tiene su propia conexión en backend/core/Database.php.
 */
$host = "localhost";
$db   = "tienda_alexander";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
