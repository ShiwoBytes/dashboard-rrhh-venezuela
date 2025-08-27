<?php
session_start();

// Verificar si el usuario ha iniciado sesión, si no, redirigirlo a la página de login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard de RRHH</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h2>Menú</h2>
            <a href="#">Inicio</a>
            <a href="#">Empleados</a>
            <a href="#">Reportes</a>
            <a href="../auth/logout.php">Cerrar Sesión</a>
        </div>
        <div class="main-content">
            <header>
                <h1>Bienvenido al Dashboard, <?= htmlspecialchars($_SESSION["usuario"]); ?></h1>
            </header>
            <div class="content">
                <!-- Aquí irán los gráficos y estadísticas -->
                <p>Contenido del dashboard en construcción.</p>
            </div>
        </div>
    </div>
</body>
</html>