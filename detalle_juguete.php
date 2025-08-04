<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

$juguete = null;
if (isset($_GET['id'])) {
    try {
        $sql = "SELECT * FROM JUGUETES WHERE id_juguete = :id_juguete";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_juguete', $_GET['id'], PDO::PARAM_INT);
        $stmt->execute();
        $juguete = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error al cargar el juguete: " . $e->getMessage());
    }
}

if (!$juguete) {
    echo "<div class='container'><p>Juguete no encontrado.</p></div>";
} else {
?>
<div class="container">
    <div class="detalle-juguete-container">
        <div class="detalle-imagen">
            <img src="images/<?php echo htmlspecialchars($juguete['imagen']); ?>" alt="<?php echo htmlspecialchars($juguete['nombre']); ?>">
        </div>
        <div class="detalle-info">
            <h1><?php echo htmlspecialchars($juguete['nombre']); ?></h1>
            <p class="detalle-precio">$<?php echo number_format($juguete['precio'], 0, ',', '.'); ?></p>
            <p><?php echo nl2br(htmlspecialchars($juguete['descripcion'])); ?></p>
            
            <form action="agregar_carrito.php" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($juguete['id_juguete']); ?>">
                <div class="form-group">
                    <label for="cantidad">Cantidad:</label>
                    <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="100" required>
                </div>
                <button type="submit" class="btn">Añadir al Carrito</button>
            </form>
            <a href="javascript:history.back()" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
<?php
}
require_once 'includes/footer.php';
?>
?>