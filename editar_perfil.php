<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$mensaje_exito = '';
$mensaje_error = '';

// Procesar el formulario si se ha enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $nueva_contrasena = $_POST['nueva_contrasena'] ?? '';
    $confirmar_contrasena = $_POST['confirmar_contrasena'] ?? '';

    // Validación de campos
    if (empty($nombre) || empty($email)) {
        $mensaje_error = "El nombre y el email son campos obligatorios.";
    } else {
        try {
            $pdo->beginTransaction();

            // Actualizar datos de usuario
            $sql_update_user = "UPDATE USUARIOS SET nombre = :nombre, email = :email, direccion = :direccion, telefono = :telefono WHERE id_usuario = :id_usuario";
            $stmt_update_user = $pdo->prepare($sql_update_user);
            $stmt_update_user->bindParam(':nombre', $nombre);
            $stmt_update_user->bindParam(':email', $email);
            $stmt_update_user->bindParam(':direccion', $direccion);
            $stmt_update_user->bindParam(':telefono', $telefono);
            $stmt_update_user->bindParam(':id_usuario', $id_usuario);
            $stmt_update_user->execute();

            // Actualizar contraseña si se proporcionó una nueva
            if (!empty($nueva_contrasena)) {
                if ($nueva_contrasena !== $confirmar_contrasena) {
                    $mensaje_error = "La nueva contraseña y su confirmación no coinciden.";
                } else {
                    $contrasena_hashed = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
                    $sql_update_password = "UPDATE USUARIOS SET contrasena = :contrasena WHERE id_usuario = :id_usuario";
                    $stmt_update_password = $pdo->prepare($sql_update_password);
                    $stmt_update_password->bindParam(':contrasena', $contrasena_hashed);
                    $stmt_update_password->bindParam(':id_usuario', $id_usuario);
                    $stmt_update_password->execute();
                }
            }
            
            $pdo->commit();
            
            // Actualizar la variable de sesión con el nuevo nombre
            $_SESSION['usuario_nombre'] = $nombre;
            $mensaje_exito = "Tus datos han sido actualizados exitosamente.";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $mensaje_error = "Error al actualizar tus datos: " . $e->getMessage();
        }
    }
}

// Obtener los datos actuales del usuario para mostrarlos en el formulario
$usuario_actual = [];
try {
    $sql_get_user = "SELECT nombre, email, direccion, telefono FROM USUARIOS WHERE id_usuario = :id_usuario";
    $stmt_get_user = $pdo->prepare($sql_get_user);
    $stmt_get_user->bindParam(':id_usuario', $id_usuario);
    $stmt_get_user->execute();
    $usuario_actual = $stmt_get_user->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar los datos del usuario: " . $e->getMessage());
}

?>

<div class="container">
    <div class="form-container">
        <h2>Cambiar Datos de Usuario</h2>
        
        <?php if ($mensaje_exito): ?>
            <div class="message success"><?php echo $mensaje_exito; ?></div>
        <?php endif; ?>
        
        <?php if ($mensaje_error): ?>
            <div class="message error"><?php echo $mensaje_error; ?></div>
        <?php endif; ?>

        <form action="editar_perfil.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario_actual['nombre'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario_actual['email'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($usuario_actual['direccion'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($usuario_actual['telefono'] ?? ''); ?>">
            </div>
            <hr>
            <p><strong>Cambiar Contraseña (opcional)</strong></p>
            <div class="form-group">
                <label for="nueva_contrasena">Nueva Contraseña</label>
                <input type="password" id="nueva_contrasena" name="nueva_contrasena">
            </div>
            <div class="form-group">
                <label for="confirmar_contrasena">Confirmar Nueva Contraseña</label>
                <input type="password" id="confirmar_contrasena" name="confirmar_contrasena">
            </div>
            
            <button type="submit" class="btn btn-secondary" style="width: 100%;">Guardar Cambios</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>