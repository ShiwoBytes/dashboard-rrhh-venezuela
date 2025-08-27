<?php
session_start();

// Si ya hay una sesión activa, redirigir al dashboard
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: ../pages/dashboard.php");
    exit;
}

require_once '../includes/config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    if (empty($usuario) || empty($password)) {
        $error = 'Por favor, ingrese usuario y contraseña.';
    } else {
        $stmt = $conn->prepare("SELECT id, usuario, password FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $usuario_db, $password_hashed);
            if ($stmt->fetch()) {
                if (password_verify($password, $password_hashed)) {
                    // Contraseña correcta, iniciar sesión
                    session_regenerate_id(true); // Prevenir fijación de sesión
                    $_SESSION["loggedin"] = true;
                    $_SESSION["id"] = $id;
                    $_SESSION["usuario"] = $usuario_db;
                    header("location: ../pages/dashboard.php");
                } else {
                    $error = 'La contraseña no es válida.';
                }
            }
        } else {
            $error = 'No se encontró una cuenta con ese nombre de usuario.';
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
    <title>Login - Dashboard RRHH</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="glass-container">
        <h2>Login</h2>
        <p>Dashboard de Recursos Humanos</p>
        
        <?php if(!empty($error)): ?>
            <p class="message error"><?= $error ?></p>
        <?php endif; ?>

        <form action="index.php" method="post">
            <div class="input-group">
                <label for="usuario">Usuario</label>
                <input type="text" name="usuario" id="usuario" required>
            </div>
            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit">Acceder</button>
        </form>
    </div>
</body>
</html>