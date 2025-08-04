<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_carrito']) && isset($_POST['action'])) {
    $id_carrito = filter_var($_POST['id_carrito'], FILTER_SANITIZE_NUMBER_INT);
    $action = $_POST['action'];

    try {
        $sql = "SELECT id_juguete, cantidad FROM CARRITO WHERE id_carrito = :id_carrito";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_carrito', $id_carrito, PDO::PARAM_INT);
        $stmt->execute();
        $item = $stmt->fetch();

        if ($item) {
            $id_juguete = $item['id_juguete'];
            $cantidad_actual = $item['cantidad'];

            if ($action == 'increase') {
                $sql_stock = "SELECT cantidad_inventario FROM JUGUETES WHERE id_juguete = :id_juguete";
                $stmt_stock = $pdo->prepare($sql_stock);
                $stmt_stock->bindParam(':id_juguete', $id_juguete, PDO::PARAM_INT);
                $stmt_stock->execute();
                $stock = $stmt_stock->fetch()['cantidad_inventario'];
                if ($cantidad_actual < $stock) {
                    $nueva_cantidad = $cantidad_actual + 1;
                    $sql_update = "UPDATE CARRITO SET cantidad = :cantidad WHERE id_carrito = :id_carrito";
                    $stmt_update = $pdo->prepare($sql_update);
                    $stmt_update->bindParam(':cantidad', $nueva_cantidad, PDO::PARAM_INT);
                    $stmt_update->bindParam(':id_carrito', $id_carrito, PDO::PARAM_INT);
                    $stmt_update->execute();
                }
            } elseif ($action == 'decrease' && $cantidad_actual > 1) {
                $nueva_cantidad = $cantidad_actual - 1;
                $sql_update = "UPDATE CARRITO SET cantidad = :cantidad WHERE id_carrito = :id_carrito";
                $stmt_update = $pdo->prepare($sql_update);
                $stmt_update->bindParam(':cantidad', $nueva_cantidad, PDO::PARAM_INT);
                $stmt_update->bindParam(':id_carrito', $id_carrito, PDO::PARAM_INT);
                $stmt_update->execute();
            }
        }
    } catch (PDOException $e) {
        // Manejar error
    }
}

header("Location: carrito.php");
exit();
?>