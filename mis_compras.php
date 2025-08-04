<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php?mensaje=Para ver tus compras, debes iniciar sesión.');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$compras = [];

try {
    // Obtener todas las compras del usuario
    $sql_compras = "SELECT id_compra, fecha, total FROM COMPRAS WHERE usuario_id = :usuario_id ORDER BY fecha DESC";
    $stmt_compras = $pdo->prepare($sql_compras);
    $stmt_compras->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
    $stmt_compras->execute();
    $compras = $stmt_compras->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al cargar las compras: " . $e->getMessage());
}
?>

<div class="container">
    <div class="responsive-box">
        <h2>Mis Compras</h2>
        
        <?php if (!empty($compras)): ?>
            <?php foreach ($compras as $compra): ?>
                <div class="compra-card">
                    <div class="compra-products-box">
                        <h4 class="detalle-titulo">Productos del Pedido #<?php echo htmlspecialchars($compra['id_compra']); ?></h4>
                        <div class="producto-list-grid">
                            <?php 
                            try {
                                $sql_detalle = "SELECT dc.cantidad, dc.precio_unitario, j.nombre, j.imagen 
                                                FROM DETALLE_COMPRAS dc
                                                JOIN JUGUETES j ON dc.juguete_id = j.id_juguete
                                                WHERE dc.compra_id = :compra_id";
                                $stmt_detalle = $pdo->prepare($sql_detalle);
                                $stmt_detalle->bindParam(':compra_id', $compra['id_compra'], PDO::PARAM_INT);
                                $stmt_detalle->execute();
                                $detalles = $stmt_detalle->fetchAll(PDO::FETCH_ASSOC);
                            } catch (PDOException $e) {
                                die("Error al cargar el detalle de la compra: " . $e->getMessage());
                            }
                            ?>
                            <?php foreach ($detalles as $detalle): ?>
                                <div class="producto-item-card">
                                    <div class="producto-imagen-wrapper">
                                        <img src="images/<?php echo htmlspecialchars($detalle['imagen']); ?>" alt="<?php echo htmlspecialchars($detalle['nombre']); ?>">
                                    </div>
                                    <div class="producto-info">
                                        <p class="producto-nombre"><?php echo htmlspecialchars($detalle['nombre']); ?></p>
                                        <span class="producto-cantidad">Cantidad: x<?php echo htmlspecialchars($detalle['cantidad']); ?></span>
                                        <span class="producto-precio">$<?php echo number_format($detalle['precio_unitario'], 0, ',', '.'); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="compra-summary-box">
                        <h4 class="summary-titulo">Resumen de la Compra</h4>
                        <p class="summary-line"><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($compra['fecha'])); ?></p>
                        <p class="summary-line"><strong>Total:</strong> <span class="summary-total">$<?php echo number_format($compra['total'], 0, ',', '.'); ?></span></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No has realizado ninguna compra todavía.</p>
            <div class="cart-actions" style="justify-content: center;">
                <a href="index.php" class="btn">Volver a la tienda</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>