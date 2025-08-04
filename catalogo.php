<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

$tipo_juguete = $_GET['tipo'] ?? null;
$juguetes = [];
$titulo = "Todos nuestros Juguetes";

if ($tipo_juguete) {
    try {
        $sql = "SELECT id_juguete, nombre, descripcion, precio, imagen 
                FROM JUGUETES 
                WHERE tipo_juguete = :tipo_juguete";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':tipo_juguete', $tipo_juguete, PDO::PARAM_STR);
        $stmt->execute();
        $juguetes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $titulo = "Juguetes: " . htmlspecialchars($tipo_juguete);
    } catch (PDOException $e) {
        die("Error en la conexión o consulta a la base de datos: " . $e->getMessage());
    }
} else {
    try {
        $sql = "SELECT id_juguete, nombre, descripcion, precio, imagen FROM JUGUETES";
        $stmt = $pdo->query($sql);
        $juguetes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error en la conexión o consulta a la base de datos: " . $e->getMessage());
    }
}
?>

<div class="container">
    <div class="hero-slogan">
        <h1><?php echo $titulo; ?></h1>
        <p>Explora nuestra gran variedad de productos.</p>
    </div>

    <div class="juguetes-grid">
        <?php if (!empty($juguetes)): ?>
            <?php foreach ($juguetes as $juguete): ?>
                <div class="juguete-card">
                    <img src="images/<?php echo htmlspecialchars($juguete['imagen']); ?>" alt="<?php echo htmlspecialchars($juguete['nombre']); ?>">
                    <h3><?php echo htmlspecialchars($juguete['nombre']); ?></h3>
                    <p class="precio">$<?php echo number_format($juguete['precio'], 0, ',', '.'); ?></p>
                    <a href="detalle_juguete.php?id=<?php echo htmlspecialchars($juguete['id_juguete']); ?>" class="btn">Agregar al Carrito</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No se encontraron juguetes de este tipo.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>