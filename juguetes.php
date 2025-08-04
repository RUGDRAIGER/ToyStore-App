<?php 
require_once 'includes/header.php';
require_once 'db_connection.php';

$tipo = $_GET['tipo'] ?? 'Todos';

$sql = "SELECT * FROM JUGUETES";
if ($tipo != 'Todos') {
    $sql .= " WHERE tipo_juguete = :tipo";
}

$stmt = $pdo->prepare($sql);
if ($tipo != 'Todos') {
    $stmt->bindParam(':tipo', $tipo);
}
$stmt->execute();
$juguetes = $stmt->fetchAll();
?>

<div class="container">
    <h1>Juguetes: <?php echo htmlspecialchars($tipo); ?></h1>
    <div class="juguetes-grid">
        <?php if ($juguetes): ?>
            <?php foreach ($juguetes as $juguete): ?>
                <div class="juguete-card">
                    <img src="https://via.placeholder.com/250x250?text=<?php echo urlencode($juguete['nombre']); ?>" alt="<?php echo htmlspecialchars($juguete['nombre']); ?>">
                    <h3><?php echo htmlspecialchars($juguete['nombre']); ?></h3>
                    <p>Edad: <?php echo htmlspecialchars($juguete['edad']); ?></p>
                    <p class="precio">$<?php echo number_format($juguete['precio'], 2); ?></p>
                    <a href="detalle_juguete.php?id=<?php echo $juguete['id_juguete']; ?>" class="btn">Ver Detalles</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay juguetes de este tipo disponibles.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>