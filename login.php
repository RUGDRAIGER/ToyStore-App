<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

$message = '';
$message_class = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $contrasena = $_POST['contrasena'] ?? '';

    if (empty($email) || empty($contrasena)) {
        $message = "Por favor, complete todos los campos.";
        $message_class = "error";
    } else {
        try {
            $sql = "SELECT id_usuario, nombre, contrasena FROM USUARIOS WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                header("Location: index.php");
                exit();
            } else {
                $message = "Correo electrónico o contraseña incorrectos.";
                $message_class = "error";
            }
        } catch (PDOException $e) {
            $message = "Error de conexión: " . $e->getMessage();
            $message_class = "error";
        }
    }
}
?>

<div class="container form-container">
    <h2>Iniciar Sesión</h2>
    <?php if ($message): ?>
        <p class="message <?php echo $message_class; ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" required>
            <p id="email-message" style="font-size: 0.8em; margin-top: 5px;"></p>
        </div>
        <div class="form-group">
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>
        </div>
        <button type="submit" class="btn">Acceder</button>
    </form>
    <div class="link-recovery">
        <a href="recuperar_contrasena.php">¿Olvidaste tu contraseña?</a>
    </div>
    <p class="mt-2">¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>
</div>

<?php require_once 'includes/footer.php'; ?>