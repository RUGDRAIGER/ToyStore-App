<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

$juguetes_por_tipo = [];
$tipos_juguetes = ['Educativo', 'Acción', 'Mesa'];

try {
    foreach ($tipos_juguetes as $tipo) {
        $sql = "SELECT id_juguete, nombre, descripcion, precio, imagen 
                FROM JUGUETES 
                WHERE tipo_juguete = :tipo_juguete 
                ORDER BY RAND() 
                LIMIT 2";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':tipo_juguete', $tipo, PDO::PARAM_STR);
        $stmt->execute();
        $juguetes_por_tipo[$tipo] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    die("Error en la conexión o consulta a la base de datos: " . $e->getMessage());
}
?>

<div class="container">
    <div class="hero-slogan">
        <h1>¡Bienvenido a ToyStore!</h1>
        <p>Los mejores juguetes para todas las edades.</p>
    </div>

    <?php foreach ($tipos_juguetes as $tipo): ?>
        <section class="seccion-juguetes">
            <h2 class="seccion-titulo"><?php echo htmlspecialchars($tipo); ?></h2>
            <div class="juguetes-grid">
                <?php if (!empty($juguetes_por_tipo[$tipo])): ?>
                    <?php foreach ($juguetes_por_tipo[$tipo] as $juguete): ?>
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
            <div class="ver-mas">
                 <a href="catalogo.php?tipo=<?php echo htmlspecialchars($tipo); ?>" class="btn btn-secondary">Ver más de <?php echo htmlspecialchars($tipo); ?></a>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>