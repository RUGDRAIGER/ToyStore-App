<?php
require_once 'includes/header.php';
require_once 'db_connection.php';

$message = '';
$message_class = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $contrasena = $_POST['contrasena'] ?? '';
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if (empty($nombre) || empty($email) || empty($contrasena) || empty($direccion) || empty($telefono)) {
        $message = "Todos los campos son obligatorios.";
        $message_class = "error";
    } else {
        $contrasena_hashed = password_hash($contrasena, PASSWORD_DEFAULT);
        try {
            $sql = "INSERT INTO USUARIOS (nombre, email, contrasena, direccion, telefono) VALUES (:nombre, :email, :contrasena, :direccion, :telefono)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':contrasena', $contrasena_hashed, PDO::PARAM_STR);
            $stmt->bindParam(':direccion', $direccion, PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $telefono, PDO::PARAM_STR);
            $stmt->execute();

            $message = "¡Registro exitoso! Ya puedes iniciar sesión.";
            $message_class = "success";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "El correo electrónico ya está registrado.";
                $message_class = "error";
            } else {
                $message = "Error al registrar el usuario: " . $e->getMessage();
                $message_class = "error";
            }
        }
    }
}
?>

<div class="container form-container">
    <h2>Registro de Nuevo Usuario</h2>
    <?php if ($message): ?>
        <p class="message <?php echo $message_class; ?>"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <form action="registro.php" method="POST">
        <div class="form-group">
            <label for="nombre">Nombre completo:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="form-group">
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>
            <p id="password-strength"></p>
        </div>
        <div class="form-group">
            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" required>
        </div>
        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" required>
        </div>
        <button type="submit" class="btn">Registrar</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>