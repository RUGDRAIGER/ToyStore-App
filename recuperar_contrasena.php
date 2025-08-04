<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

$message = '';
$message_class = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    if (empty($email)) {
        $message = "Por favor, ingresa tu correo electrónico.";
        $message_class = "error";
    } else {
        try {
            $sql = "SELECT id_usuario FROM USUARIOS WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            $usuario = $stmt->fetch();
            if ($usuario) {
                $token = bin2hex(random_bytes(32));
                $expiracion = date("Y-m-d H:i:s", strtotime('+1 hour'));

                $sql_update = "UPDATE USUARIOS SET token_recuperacion = :token, token_expiracion = :expiracion WHERE id_usuario = :id_usuario";
                $stmt_update = $pdo->prepare($sql_update);
                $stmt_update->bindParam(':token', $token, PDO::PARAM_STR);
                $stmt_update->bindParam(':expiracion', $expiracion);
                $stmt_update->bindParam(':id_usuario', $usuario['id_usuario'], PDO::PARAM_INT);
                $stmt_update->execute();

                $enlace_recuperacion = "http://" . $_SERVER['HTTP_HOST'] . "/toystore/resetear_contrasena.php?token=" . $token;
                
                $message = "Se ha simulado el envío de un correo para restablecer tu contraseña. Haz clic en el siguiente enlace:<br><br><a href='$enlace_recuperacion'>$enlace_recuperacion</a>";
                $message_class = "success";
            } else {
                $message = "El correo electrónico no se encuentra registrado.";
                $message_class = "error";
            }
        } catch (PDOException $e) {
            $message = "Error al procesar la solicitud: " . $e->getMessage();
            $message_class = "error";
        }
    }
}
?>
<div class="container form-container">
    <h2>Recuperar Contraseña</h2>
    <?php if ($message): ?>
        <p class="message <?php echo $message_class; ?>"><?php echo $message; ?></p>
    <?php endif; ?>
    <form action="recuperar_contrasena.php" method="POST">
        <div class="form-group">
            <label for="email">Ingresa tu correo electrónico:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <button type="submit" class="btn">Enviar enlace</button>
    </form>
</div>
<?php require_once 'includes/footer.php'; ?>