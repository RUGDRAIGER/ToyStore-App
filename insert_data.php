<?php
// insert_data.php

require_once 'db_connection.php';

$juguetes = [
    ['nombre' => 'Set de Química para Niños', 'descripcion' => 'Kit con 20 experimentos seguros para introducir a los niños en la ciencia.', 'edad' => '8+', 'precio' => 35500, 'cantidad_inventario' => 25, 'tipo_juguete' => 'Educativo', 'imagen' => 'quimica.jpg'],
    ['nombre' => 'Globo Terráqueo Interactivo', 'descripcion' => 'Globo terráqueo con lápiz electrónico que lee información sobre países y capitales.', 'edad' => '6+', 'precio' => 49990, 'cantidad_inventario' => 18, 'tipo_juguete' => 'Educativo', 'imagen' => 'globo.jpg'],
    ['nombre' => 'Kit de Robótica Programable', 'descripcion' => 'Un robot que se puede armar y programar para realizar tareas sencillas.', 'edad' => '10+', 'precio' => 75000, 'cantidad_inventario' => 12, 'tipo_juguete' => 'Educativo', 'imagen' => 'robotica.jpg'],
    ['nombre' => 'Rompecabezas del Cuerpo Humano', 'descripcion' => 'Rompecabezas en 3D para aprender sobre los órganos y el esqueleto.', 'edad' => '7+', 'precio' => 28750, 'cantidad_inventario' => 35, 'tipo_juguete' => 'Educativo', 'imagen' => 'cuerpo_humano.jpg'],
    ['nombre' => 'Microscopio de Juguete', 'descripcion' => 'Microscopio funcional con aumento para explorar el mundo microscópico.', 'edad' => '8+', 'precio' => 42000, 'cantidad_inventario' => 20, 'tipo_juguete' => 'Educativo', 'imagen' => 'microscopio.jpg'],
    ['nombre' => 'Tablero Mágico de Aprendizaje', 'descripcion' => 'Pizarra electrónica con actividades para aprender letras y números.', 'edad' => '4+', 'precio' => 22990, 'cantidad_inventario' => 40, 'tipo_juguete' => 'Educativo', 'imagen' => 'tablero_magico.jpg'],
    ['nombre' => 'Set de Arqueología de Dinosaurios', 'descripcion' => 'Kit para desenterrar y ensamblar un esqueleto de dinosaurio.', 'edad' => '6+', 'precio' => 31500, 'cantidad_inventario' => 28, 'tipo_juguete' => 'Educativo', 'imagen' => 'arqueologia.jpg'],
    ['nombre' => 'Kit de Electrónica sin Soldadura', 'descripcion' => 'Módulos para crear circuitos eléctricos y aprender sobre electrónica.', 'edad' => '12+', 'precio' => 39990, 'cantidad_inventario' => 15, 'tipo_juguete' => 'Educativo', 'imagen' => 'electronica.jpg'],
    ['nombre' => 'Ábaco Clásico de Madera', 'descripcion' => 'Ábaco de madera para aprender a contar y realizar operaciones matemáticas.', 'edad' => '5+', 'precio' => 19990, 'cantidad_inventario' => 50, 'tipo_juguete' => 'Educativo', 'imagen' => 'abaco.jpg'],
    ['nombre' => 'Set de Geología para Niños', 'descripcion' => 'Colección de rocas y minerales con una guía explicativa.', 'edad' => '8+', 'precio' => 26000, 'cantidad_inventario' => 30, 'tipo_juguete' => 'Educativo', 'imagen' => 'geologia.jpg'],

    ['nombre' => 'Figura de Héroe Espacial', 'descripcion' => 'Figura articulada de 15 cm con accesorios y traje espacial.', 'edad' => '5+', 'precio' => 18500, 'cantidad_inventario' => 55, 'tipo_juguete' => 'Acción', 'imagen' => 'heroe_espacial.jpg'],
    ['nombre' => 'Guerrero Cibernético', 'descripcion' => 'Figura de acción con armadura y espada láser desmontable.', 'edad' => '6+', 'precio' => 21000, 'cantidad_inventario' => 45, 'tipo_juguete' => 'Acción', 'imagen' => 'guerrero_cibernetico.jpg'],
    ['nombre' => 'Princesa Guerrera', 'descripcion' => 'Figura de acción con arco y flechas, lista para la batalla.', 'edad' => '5+', 'precio' => 17990, 'cantidad_inventario' => 60, 'tipo_juguete' => 'Acción', 'imagen' => 'princesa_guerrera.jpg'],
    ['nombre' => 'Villano de las Sombras', 'descripcion' => 'Figura con capa y efectos de luz LED en los ojos.', 'edad' => '7+', 'precio' => 24500, 'cantidad_inventario' => 38, 'tipo_juguete' => 'Acción', 'imagen' => 'villano.jpg'],
    ['nombre' => 'Titán de Combate', 'descripcion' => 'Figura grande de 25 cm con armadura y múltiples puntos de articulación.', 'edad' => '8+', 'precio' => 39990, 'cantidad_inventario' => 22, 'tipo_juguete' => 'Acción', 'imagen' => 'titan.jpg'],
    ['nombre' => 'Guardián del Bosque', 'descripcion' => 'Figura de acción con un diseño de criatura mítica y accesorios naturales.', 'edad' => '6+', 'precio' => 16990, 'cantidad_inventario' => 50, 'tipo_juguete' => 'Acción', 'imagen' => 'guardian.jpg'],
    ['nombre' => 'Héroe Acuático', 'descripcion' => 'Figura resistente al agua con tridente y aletas móviles.', 'edad' => '5+', 'precio' => 20000, 'cantidad_inventario' => 33, 'tipo_juguete' => 'Acción', 'imagen' => 'heroe_acuatico.jpg'],
    ['nombre' => 'Explorador Espacial', 'descripcion' => 'Figura con casco removible y mochila propulsora.', 'edad' => '7+', 'precio' => 23500, 'cantidad_inventario' => 29, 'tipo_juguete' => 'Acción', 'imagen' => 'explorador.jpg'],
    ['nombre' => 'Caballero Dragón', 'descripcion' => 'Figura de un caballero medieval con armadura y un pequeño dragón.', 'edad' => '8+', 'precio' => 27990, 'cantidad_inventario' => 26, 'tipo_juguete' => 'Acción', 'imagen' => 'caballero_dragon.jpg'],
    ['nombre' => 'Hechicera Cósmica', 'descripcion' => 'Figura con efectos de purpurina y un bastón mágico.', 'edad' => '6+', 'precio' => 19500, 'cantidad_inventario' => 48, 'tipo_juguete' => 'Acción', 'imagen' => 'hechicera.jpg'],

    ['nombre' => 'Estrategia Galáctica', 'descripcion' => 'Juego de estrategia para 2-4 jugadores sobre la conquista del espacio.', 'edad' => '10+', 'precio' => 49990, 'cantidad_inventario' => 15, 'tipo_juguete' => 'Mesa', 'imagen' => 'estrategia_galactica.jpg'],
    ['nombre' => 'El Tesoro del Pirata', 'descripcion' => 'Juego de mesa cooperativo para encontrar un tesoro escondido.', 'edad' => '7+', 'precio' => 34000, 'cantidad_inventario' => 20, 'tipo_juguete' => 'Mesa', 'imagen' => 'tesoro_pirata.jpg'],
    ['nombre' => 'Aventura Medieval', 'descripcion' => 'Juego de rol de mesa con figuras y un tablero modular.', 'edad' => '12+', 'precio' => 55000, 'cantidad_inventario' => 10, 'tipo_juguete' => 'Mesa', 'imagen' => 'aventura_medieval.jpg'],
    ['nombre' => 'Ajedrez de Cristal', 'descripcion' => 'Clásico ajedrez con piezas de cristal y tablero elegante.', 'edad' => '8+', 'precio' => 65000, 'cantidad_inventario' => 8, 'tipo_juguete' => 'Mesa', 'imagen' => 'ajedrez_cristal.jpg'],
    ['nombre' => 'Carrera de Fórmulas', 'descripcion' => 'Juego de dados y movimiento para simular una carrera de coches.', 'edad' => '6+', 'precio' => 29990, 'cantidad_inventario' => 25, 'tipo_juguete' => 'Mesa', 'imagen' => 'carrera_formulas.jpg'],
    ['nombre' => 'El Misterio del Asesinato', 'descripcion' => 'Juego de deducción para resolver un crimen en una mansión antigua.', 'edad' => '14+', 'precio' => 38500, 'cantidad_inventario' => 18, 'tipo_juguete' => 'Mesa', 'imagen' => 'misterio_asesinato.jpg'],
    ['nombre' => 'Ciudades del Mundo', 'descripcion' => 'Juego de mesa de cartas para construir ciudades icónicas.', 'edad' => '8+', 'precio' => 24000, 'cantidad_inventario' => 32, 'tipo_juguete' => 'Mesa', 'imagen' => 'ciudades.jpg'],
    ['nombre' => 'Juego de Cartas de Monstruos', 'descripcion' => 'Juego de cartas coleccionables para duelos de monstruos.', 'edad' => '10+', 'precio' => 15990, 'cantidad_inventario' => 40, 'tipo_juguete' => 'Mesa', 'imagen' => 'cartas_monstruos.jpg'],
    ['nombre' => 'Batalla de Tanques', 'descripcion' => 'Juego de guerra de mesa con miniaturas de tanques y terrenos.', 'edad' => '12+', 'precio' => 45000, 'cantidad_inventario' => 12, 'tipo_juguete' => 'Mesa', 'imagen' => 'batalla_tanques.jpg'],
    ['nombre' => 'La Isla Olvidada', 'descripcion' => 'Juego de mesa de supervivencia para 1-4 jugadores.', 'edad' => '10+', 'precio' => 33750, 'cantidad_inventario' => 28, 'tipo_juguete' => 'Mesa', 'imagen' => 'isla_olvidada.jpg']
];

$sql = "INSERT INTO JUGUETES (nombre, descripcion, edad, precio, cantidad_inventario, tipo_juguete, imagen) VALUES (:nombre, :descripcion, :edad, :precio, :cantidad_inventario, :tipo_juguete, :imagen)";
$stmt = $pdo->prepare($sql);

try {
    $pdo->beginTransaction();
    foreach ($juguetes as $juguete) {
        $stmt->execute($juguete);
    }
    $pdo->commit();
    echo "¡30 juguetes insertados exitosamente!";
} catch (PDOException $e) {
    $pdo->rollBack();
    echo "Error al insertar los nuevos datos: " . $e->getMessage();
}
?>