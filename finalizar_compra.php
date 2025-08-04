<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php?mensaje=Para finalizar la compra, debe iniciar sesión.');
    exit();
}

// Verificar que el carrito no esté vacío
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header('Location: carrito.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$carrito = $_SESSION['carrito'];
$total_compra = 0;

foreach ($carrito as $item) {
    $total_compra += $item['precio'] * $item['cantidad'];
}

try {
    $pdo->beginTransaction();

    // 1. Insertar la compra en la tabla COMPRAS
    $sql_compra = "INSERT INTO COMPRAS (usuario_id, fecha, total) VALUES (:usuario_id, NOW(), :total)";
    $stmt_compra = $pdo->prepare($sql_compra);
    $stmt_compra->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
    $stmt_compra->bindParam(':total', $total_compra, PDO::PARAM_STR);
    $stmt_compra->execute();
    $compra_id = $pdo->lastInsertId();

    // 2. Insertar los detalles de la compra en la tabla DETALLE_COMPRAS
    $sql_detalle = "INSERT INTO DETALLE_COMPRAS (compra_id, juguete_id, cantidad, precio_unitario) VALUES (:compra_id, :juguete_id, :cantidad, :precio_unitario)";
    $stmt_detalle = $pdo->prepare($sql_detalle);

    foreach ($carrito as $item) {
        $stmt_detalle->bindParam(':compra_id', $compra_id, PDO::PARAM_INT);
        $stmt_detalle->bindParam(':juguete_id', $item['id'], PDO::PARAM_INT);
        $stmt_detalle->bindParam(':cantidad', $item['cantidad'], PDO::PARAM_INT);
        $stmt_detalle->bindParam(':precio_unitario', $item['precio'], PDO::PARAM_STR);
        $stmt_detalle->execute();
    }

    $pdo->commit();

    // Vaciar el carrito después de la compra exitosa
    unset($_SESSION['carrito']);

    $mensaje_exito = "¡Gracias por tu compra! Tu pedido N° " . $compra_id . " ha sido procesado con éxito.";

} catch (PDOException $e) {
    $pdo->rollBack();
    $mensaje_error = "Hubo un error al procesar tu compra. Por favor, inténtalo de nuevo. Error: " . $e->getMessage();
}
?>

<div class="container">
    <div class="responsive-box">
        <?php if (isset($mensaje_exito)): ?>
            <div class="message success">
                <h2>Compra Finalizada</h2>
                <p><?php echo htmlspecialchars($mensaje_exito); ?></p>
                <a href="index.php" class="btn btn-secondary">Volver a la tienda</a>
                <a href="mis_compras.php" class="btn">Ver mis compras</a>
            </div>
        <?php elseif (isset($mensaje_error)): ?>
            <div class="message error">
                <h2>Error en la Compra</h2>
                <p><?php echo htmlspecialchars($mensaje_error); ?></p>
                <a href="carrito.php" class="btn btn-secondary">Volver al carrito</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>