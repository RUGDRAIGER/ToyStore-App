<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

$message = '';
$message_class = '';
$token = $_GET['token'] ?? '';
$usuario_id = null;

try {
    if (!empty($token)) {
        $sql = "SELECT id_usuario FROM USUARIOS WHERE token_recuperacion = :token AND token_expiracion > NOW()";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        $usuario = $stmt->fetch();
        
        if ($usuario) {
            $usuario_id = $usuario['id_usuario'];
        } else {
            $message = "El enlace de recuperación no es válido o ha expirado.";
            $message_class = "error";
        }
    } else {
        $message = "Token de recuperación no proporcionado.";
        $message_class = "error";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['token'])) {
        $new_token = $_POST['token'];
        $new_contrasena = $_POST['contrasena'] ?? '';

        $sql_verify = "SELECT id_usuario FROM USUARIOS WHERE token_recuperacion = :token AND token_expiracion > NOW()";
        $stmt_verify = $pdo->prepare($sql_verify);
        $stmt_verify->bindParam(':token', $new_token);
        $stmt_verify->execute();
        $usuario_verify = $stmt_verify->fetch();

        if ($usuario_verify) {
            $contrasena_hashed = password_hash($new_contrasena, PASSWORD_DEFAULT);
            $sql_update = "UPDATE USUARIOS SET contrasena = :contrasena, token_recuperacion = NULL, token_expiracion = NULL WHERE id_usuario = :id_usuario";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->bindParam(':contrasena', $contrasena_hashed);
            $stmt_update->bindParam(':id_usuario', $usuario_verify['id_usuario']);
            $stmt_update->execute();

            $message = "Tu contraseña ha sido actualizada con éxito. Ya puedes iniciar sesión.";
            $message_class = "success";
            $usuario_id = null;
        } else {
            $message = "El enlace ha expirado o es inválido. Por favor, solicita uno nuevo.";
            $message_class = "error";
        }
    }
} catch (PDOException $e) {
    $message = "Error: " . $e->getMessage();
    $message_class = "error";
}
?>

<div class="container form-container">
    <h2>Restablecer Contraseña</h2>
    <?php if ($message): ?>
        <p class="message <?php echo $message_class; ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if ($usuario_id): ?>
        <form action="resetear_contrasena.php" method="POST">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            <div class="form-group">
                <label for="contrasena">Nueva contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required>
            </div>
            <button type="submit" class="btn">Cambiar contraseña</button>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>