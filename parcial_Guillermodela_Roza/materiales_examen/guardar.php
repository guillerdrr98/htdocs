<?php
    session_start();
    $usuarioActual = $_SESSION['nombre'];
    unset($_SESSION['ronda']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Piedra, papel o tijera - Guardar</title>
</head>
<body>
    <h1>Usuario: <?php echo htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8'); ?></h1>

    <p><a href="estadisticas.php">Ver estadísticas</a></p>
    <p><a href="index.php">Cambiar de usuario</a></p>
</body>
</html>