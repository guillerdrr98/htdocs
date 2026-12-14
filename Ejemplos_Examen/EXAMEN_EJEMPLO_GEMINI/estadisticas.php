<?php
    session_start();

    require_once 'config.php';
    require_once 'bd.php';

    $loginActual = $_SESSION['login'];

    $con = conectar();
    $jugadores = obtenerEstadisticas($con);
    mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Estadísticas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #888; padding: 8px 16px; text-align: left; }
        th { background-color: #e3f2fd; }
    </style>
</head>
<body>
    <h1>Estadísticas - usuario: <?php echo htmlspecialchars($loginActual, ENT_QUOTES, 'UTF-8'); ?></h1>

    <table>
        <thead>
            <tr>
                <th>Jugador</th>
                <th>Partidas</th>
                <th>Tiradas</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jugadores as $jugador): ?>
                <tr>
                    <td><?php echo htmlspecialchars($jugador['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo (int) $jugador['partidas']; ?></td>
                    <td><?php echo (int) $jugador['tiradas']; ?></td>
                    <td><?php echo (int) $jugador['balance']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="jugar.php">Volver a jugar</a></p>
</body>
</html>