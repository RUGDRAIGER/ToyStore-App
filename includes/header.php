<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToyStore</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php">ToyStore</a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropbtn">Catálogo <i class="fas fa-caret-down"></i></a>
                        <div class="dropdown-content">
                            <a href="catalogo.php?tipo=Educativo">Educativo</a>
                            <a href="catalogo.php?tipo=Acción">Acción</a>
                            <a href="catalogo.php?tipo=Mesa">Mesa</a>
                        </div>
                    </li>
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <li class="dropdown">
                            <a href="#" class="dropbtn">Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?> <i class="fas fa-caret-down"></i></a>
                            <div class="dropdown-content">
                                <a href="mis_compras.php">Mis Compras</a>
                                <a href="editar_perfil.php">Cambiar Datos de Usuario</a>
                                <a href="logout.php">Cerrar Sesión</a>
                            </div>
                        </li>
                    <?php else: ?>
                        <li><a href="login.php">Iniciar Sesión</a></li>
                        <li><a href="registro.php">Registrarse</a></li>
                    <?php endif; ?>
                    <li>
                        <a href="carrito.php" class="carrito-link">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="carrito-count">
                                <?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>
                            </span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>