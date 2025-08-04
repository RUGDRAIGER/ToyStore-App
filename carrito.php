<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

// Si se recibe una acción de actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_carrito'])) {
    if (isset($_POST['cantidad']) && is_array($_POST['cantidad'])) {
        foreach ($_POST['cantidad'] as $id_juguete => $cantidad) {
            $cantidad = intval($cantidad);
            if ($cantidad > 0) {
                $_SESSION['carrito'][$id_juguete]['cantidad'] = $cantidad;
            } else {
                // Si la cantidad es 0 o menos, eliminamos el producto del carrito
                unset($_SESSION['carrito'][$id_juguete]);
            }
        }
    }
    // Redirigir para evitar reenvío del formulario
    header('Location: carrito.php');
    exit();
}

// Si se recibe una acción de eliminación directa
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['eliminar'])) {
    $id_juguete = $_POST['eliminar'];
    if (isset($_SESSION['carrito'][$id_juguete])) {
        unset($_SESSION['carrito'][$id_juguete]);
    }
    // Redirigir para evitar reenvío del formulario
    header('Location: carrito.php');
    exit();
}

$carrito = $_SESSION['carrito'] ?? [];
$total_carrito = 0;
?>

<div class="container">
    <div class="responsive-box">
        <h2>Mi Carrito de Compras</h2>
        
        <?php if (!empty($carrito)): ?>
            <form action="carrito.php" method="post">
                <table class="carrito-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($carrito as $id_juguete => $item): ?>
                            <?php $subtotal = $item['precio'] * $item['cantidad']; ?>
                            <?php $total_carrito += $subtotal; ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <img src="images/<?php echo htmlspecialchars($item['imagen']); ?>" alt="<?php echo htmlspecialchars($item['nombre']); ?>" style="width: 50px; height: auto;">
                                        <span><?php echo htmlspecialchars($item['nombre']); ?></span>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($item['precio'], 0, ',', '.'); ?></td>
                                <td>
                                    <input type="number" name="cantidad[<?php echo htmlspecialchars($id_juguete); ?>]" value="<?php echo htmlspecialchars($item['cantidad']); ?>" min="0" style="width: 60px;">
                                </td>
                                <td>$<?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                                <td>
                                    <button type="submit" name="eliminar" value="<?php echo htmlspecialchars($id_juguete); ?>" class="btn btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="cart-actions" style="justify-content: space-between;">
                    <button type="submit" name="actualizar_carrito" class="btn btn-secondary">Actualizar Carrito</button>
                </div>
            </form>

            <div class="carrito-total">
                <span>Total del Carrito:</span>
                <span>$<?php echo number_format($total_carrito, 0, ',', '.'); ?></span>
            </div>

            <div class="cart-actions">
                <a href="index.php" class="btn btn-secondary">Seguir Comprando</a>
                <a href="finalizar_compra.php" class="btn">Finalizar Compra</a>
            </div>
            
        <?php else: ?>
            <p>El carrito de compras está vacío.</p>
            <div class="cart-actions" style="justify-content: center;">
                <a href="index.php" class="btn">Volver al inicio</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>