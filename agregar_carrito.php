<?php
session_start();
require_once 'db_connection.php';

// Redirigir si no se recibe un ID o cantidad
if (!isset($_POST['id']) || !isset($_POST['cantidad']) || $_POST['cantidad'] < 1) {
    header('Location: index.php');
    exit();
}

$id_juguete = $_POST['id'];
$cantidad = intval($_POST['cantidad']);

try {
    $sql = "SELECT id_juguete, nombre, precio, imagen FROM JUGUETES WHERE id_juguete = :id_juguete";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_juguete', $id_juguete, PDO::PARAM_INT);
    $stmt->execute();
    $juguete = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($juguete) {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        if (isset($_SESSION['carrito'][$id_juguete])) {
            $_SESSION['carrito'][$id_juguete]['cantidad'] += $cantidad;
        } else {
            $_SESSION['carrito'][$id_juguete] = [
                'id' => $juguete['id_juguete'],
                'nombre' => $juguete['nombre'],
                'precio' => $juguete['precio'],
                'imagen' => $juguete['imagen'],
                'cantidad' => $cantidad
            ];
        }
    }
} catch (PDOException $e) {
    die("Error al procesar la solicitud: " . $e->getMessage());
}

// Redirigir al carrito
header('Location: carrito.php');
exit();
?>