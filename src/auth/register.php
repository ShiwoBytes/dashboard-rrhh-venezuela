<?php
require_once '../includes/config.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    if (empty($usuario) || empty($password)) {
        $message = 'Por favor, rellene todos los campos.';
    } else {
        // Hash de la contraseña
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        // Preparar la sentencia para evitar inyección SQL
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $usuario, $password_hashed);

        if ($stmt->execute()) {
            $message = 'Usuario registrado con éxito. Ahora puede borrar este archivo.';
        } else {
            if ($conn->errno == 1062) { // Error de entrada duplicada
                 $message = 'Error: El nombre de usuario ya existe.';
            } else {
                 $message = "Error: " . $stmt->error;
            }
        }
        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Usuario</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="glass-container">
        <h2>Registrar Usuario Administrador</h2>
        <p>Use este formulario una vez para crear su usuario. Luego, elimine el archivo <code>register.php</code>.</p>
        
        <?php if(!empty($message)): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

        <form action="register.php" method="post">
            <div class="input-group">
                <label for="usuario">Usuario</label>
                <input type="text" name="usuario" id="usuario" required>
            </div>
            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit">Registrar</button>
        </form>
    </div>
</body>
</html>