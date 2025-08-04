<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_juguete'])) {
    $id_usuario = $_SESSION['usuario_id'];
    $id_juguete = filter_var($_POST['id_juguete'], FILTER_SANITIZE_NUMBER_INT);
    $cantidad = filter_var($_POST['cantidad'] ?? 1, FILTER_SANITIZE_NUMBER_INT);

    if ($cantidad < 1) {
        $cantidad = 1;
    }

    try {
        // Verificar si el producto ya está en el carrito del usuario
        $sql_check = "SELECT id_carrito, cantidad FROM CARRITO WHERE id_usuario = :id_usuario AND id_juguete = :id_juguete";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt_check->bindParam(':id_juguete', $id_juguete, PDO::PARAM_INT);
        $stmt_check->execute();
        $item_existente = $stmt_check->fetch();

        if ($item_existente) {
            // Si existe, actualizar la cantidad
            $nueva_cantidad = $item_existente['cantidad'] + $cantidad;
            $sql_update = "UPDATE CARRITO SET cantidad = :cantidad WHERE id_carrito = :id_carrito";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->bindParam(':cantidad', $nueva_cantidad, PDO::PARAM_INT);
            $stmt_update->bindParam(':id_carrito', $item_existente['id_carrito'], PDO::PARAM_INT);
            $stmt_update->execute();
        } else {
            // Si no existe, insertar un nuevo registro
            $sql_insert = "INSERT INTO CARRITO (id_usuario, id_juguete, cantidad) VALUES (:id_usuario, :id_juguete, :cantidad)";
            $stmt_insert = $pdo->prepare($sql_insert);
            $stmt_insert->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt_insert->bindParam(':id_juguete', $id_juguete, PDO::PARAM_INT);
            $stmt_insert->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
            $stmt_insert->execute();
        }

        header("Location: carrito.php");
        exit();

    } catch (PDOException $e) {
        echo "Error al agregar el juguete al carrito: " . $e->getMessage();
        // Redirigir con un mensaje de error si es necesario
    }
} else {
    header("Location: index.php");
    exit();
}
?>