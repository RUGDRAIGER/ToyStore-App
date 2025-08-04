<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$total = 0;
$metodo_pago = $_POST['metodo_pago'] ?? 'Debito'; // Por defecto

try {
    $pdo->beginTransaction();

    // Obtener los productos del carrito
    $sql_carrito = "SELECT c.id_juguete, c.cantidad, j.precio, j.cantidad_inventario
                    FROM CARRITO c
                    JOIN JUGUETES j ON c.id_juguete = j.id_juguete
                    WHERE c.id_usuario = :id_usuario";
    $stmt_carrito = $pdo->prepare($sql_carrito);
    $stmt_carrito->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt_carrito->execute();
    $items_carrito = $stmt_carrito->fetchAll();

    if (empty($items_carrito)) {
        header("Location: carrito.php");
        exit();
    }

    // Calcular el total y verificar stock
    foreach ($items_carrito as $item) {
        if ($item['cantidad'] > $item['cantidad_inventario']) {
            $pdo->rollBack();
            // Lógica para manejar el error de stock
            header("Location: carrito.php?error=stock_insuficiente");
            exit();
        }
        $total += $item['precio'] * $item['cantidad'];
    }

    // Insertar el pedido en la tabla PEDIDOS
    $sql_pedido = "INSERT INTO PEDIDOS (id_usuario, total, metodo_pago) VALUES (:id_usuario, :total, :metodo_pago)";
    $stmt_pedido = $pdo->prepare($sql_pedido);
    $stmt_pedido->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt_pedido->bindParam(':total', $total, PDO::PARAM_STR);
    $stmt_pedido->bindParam(':metodo_pago', $metodo_pago, PDO::PARAM_STR);
    $stmt_pedido->execute();
    $id_pedido = $pdo->lastInsertId();

    // Insertar los detalles del pedido y actualizar el stock
    $sql_detalle = "INSERT INTO DETALLE_PEDIDO (id_pedido, id_juguete, cantidad, precio_unitario) VALUES (:id_pedido, :id_juguete, :cantidad, :precio_unitario)";
    $sql_stock = "UPDATE JUGUETES SET cantidad_inventario = cantidad_inventario - :cantidad WHERE id_juguete = :id_juguete";
    $stmt_detalle = $pdo->prepare($sql_detalle);
    $stmt_stock = $pdo->prepare($sql_stock);

    foreach ($items_carrito as $item) {
        $stmt_detalle->bindParam(':id_pedido', $id_pedido, PDO::PARAM_INT);
        $stmt_detalle->bindParam(':id_juguete', $item['id_juguete'], PDO::PARAM_INT);
        $stmt_detalle->bindParam(':cantidad', $item['cantidad'], PDO::PARAM_INT);
        $stmt_detalle->bindParam(':precio_unitario', $item['precio'], PDO::PARAM_STR);
        $stmt_detalle->execute();

        $stmt_stock->bindParam(':cantidad', $item['cantidad'], PDO::PARAM_INT);
        $stmt_stock->bindParam(':id_juguete', $item['id_juguete'], PDO::PARAM_INT);
        $stmt_stock->execute();
    }

    // Vaciar el carrito del usuario
    $sql_vaciar = "DELETE FROM CARRITO WHERE id_usuario = :id_usuario";
    $stmt_vaciar = $pdo->prepare($sql_vaciar);
    $stmt_vaciar->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt_vaciar->execute();

    $pdo->commit();
    header("Location: mis_compras.php?pedido=" . $id_pedido);
    exit();

} catch (PDOException $e) {
    $pdo->rollBack();
    header("Location: carrito.php?error=db_error");
    exit();
}
?>