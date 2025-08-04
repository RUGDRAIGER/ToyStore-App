<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_carrito'])) {
    $id_carrito = filter_var($_POST['id_carrito'], FILTER_SANITIZE_NUMBER_INT);
    
    try {
        $sql = "DELETE FROM CARRITO WHERE id_carrito = :id_carrito AND id_usuario = :id_usuario";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_carrito', $id_carrito, PDO::PARAM_INT);
        $stmt->bindParam(':id_usuario', $_SESSION['usuario_id'], PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        // Manejar error
    }
}

header("Location: carrito.php");
exit();
?>