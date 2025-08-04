<?php
// db_connection.php

// Define las credenciales de conexión
define('DB_HOST', 'localhost');
define('DB_NAME', 'toys');
define('DB_USER', 'root');
define('DB_PASS', 'Pablo123#'); // Usa la contraseña que definiste

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>