<?php
// create_db.php

// Conexión sin especificar la base de datos para poder crearla
try {
    $pdo_host_only = new PDO("mysql:host=localhost", 'root', 'Pablo123#');
    $pdo_host_only->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql_create_db = "
        CREATE DATABASE IF NOT EXISTS `toys` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
        USE `toys`;

        -- Tabla USUARIOS
        CREATE TABLE IF NOT EXISTS `USUARIOS` (
            `id_usuario` INT(11) NOT NULL AUTO_INCREMENT,
            `nombre` VARCHAR(100) NOT NULL,
            `email` VARCHAR(100) NOT NULL UNIQUE,
            `contrasena` VARCHAR(255) NOT NULL,
            `direccion` VARCHAR(255) NULL,
            `telefono` VARCHAR(20) NULL,
            `token_recuperacion` VARCHAR(255) NULL,
            `token_expiracion` DATETIME NULL,
            `rol` ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
            PRIMARY KEY (`id_usuario`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        -- Tabla JUGUETES
        CREATE TABLE IF NOT EXISTS `JUGUETES` (
            `id_juguete` INT(11) NOT NULL AUTO_INCREMENT,
            `nombre` VARCHAR(255) NOT NULL,
            `descripcion` TEXT DEFAULT NULL,
            `edad` VARCHAR(50) DEFAULT NULL,
            `precio` DECIMAL(10,2) NOT NULL,
            `tipo_juguete` ENUM('Educativo', 'Acción', 'Mesa') DEFAULT NULL,
            `cantidad_inventario` INT(11) NOT NULL,
            `imagen` VARCHAR(255) DEFAULT NULL,
            PRIMARY KEY (`id_juguete`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        -- Tabla CARRITO
        -- Esta tabla almacena los ítems del carrito de forma persistente en la DB
        CREATE TABLE IF NOT EXISTS `CARRITO` (
            `id_carrito` INT(11) NOT NULL AUTO_INCREMENT,
            `id_usuario` INT(11) NOT NULL,
            `id_juguete` INT(11) NOT NULL,
            `cantidad` INT(11) NOT NULL,
            PRIMARY KEY (`id_carrito`),
            FOREIGN KEY (`id_usuario`) REFERENCES `USUARIOS` (`id_usuario`) ON DELETE CASCADE,
            FOREIGN KEY (`id_juguete`) REFERENCES `JUGUETES` (`id_juguete`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        -- Tabla PEDIDOS
        CREATE TABLE IF NOT EXISTS `PEDIDOS` (
            `id_pedido` INT(11) NOT NULL AUTO_INCREMENT,
            `id_usuario` INT(11) NOT NULL,
            `fecha_pedido` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP(),
            `estado` ENUM('pendiente','procesando','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
            `total` DECIMAL(10,2) NOT NULL,
            `metodo_pago` ENUM('Transferencia','Debito','Credito') NOT NULL,
            PRIMARY KEY (`id_pedido`),
            FOREIGN KEY (`id_usuario`) REFERENCES `USUARIOS` (`id_usuario`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        -- Tabla DETALLE_PEDIDO
        CREATE TABLE IF NOT EXISTS `DETALLE_PEDIDO` (
            `id_detalle` INT(11) NOT NULL AUTO_INCREMENT,
            `id_pedido` INT(11) NOT NULL,
            `id_juguete` INT(11) NOT NULL,
            `cantidad` INT(11) NOT NULL,
            `precio_unitario` DECIMAL(10,2) NOT NULL,
            PRIMARY KEY (`id_detalle`),
            FOREIGN KEY (`id_pedido`) REFERENCES `PEDIDOS` (`id_pedido`) ON DELETE CASCADE,
            FOREIGN KEY (`id_juguete`) REFERENCES `JUGUETES` (`id_juguete`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    $pdo_host_only->exec($sql_create_db);
    echo "¡Base de datos y tablas creadas exitosamente!";
} catch (PDOException $e) {
    die("Error al crear la base de datos y las tablas: " . $e->getMessage());
}
?>