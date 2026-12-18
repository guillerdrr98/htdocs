<?php
    session_start();

    require_once 'config.php';
    require_once 'bd.php';

    $usuarioActual = $_SESSION['nombre'];

    $con = conectar();
    $jugadores = obtenerEstadisticas($con);
    mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Piedra, papel o tijera - Estadísticas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #888; padding: 8px 16px; text-align: left; }
        th { background-color: #e3f2fd; }
    </style>
</head>
<body>
    <h1>Piedra, Papel, Tijeras - Estadísticas</h1>
    <h2>Usuario: <?php echo htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8'); ?></h2>

    <table>
        <thead>
            <tr>
                <th>Jugador</th>
                <th>Partidas</th>
                <th>Ganadas</th>
                <th>Empatadas</th>
                <th>Perdidas</th>
                <th>Puntos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jugadores as $jugador): ?>
                <tr>
                    <td><?php echo htmlspecialchars($jugador['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo (int) $jugador['partidas']; ?></td>
                    <td><?php echo (int) $jugador['ganadas']; ?></td>
                    <td><?php echo (int) $jugador['empatadas']; ?></td>
                    <td><?php echo (int) $jugador['perdidas']; ?></td>
                    <td><?php echo (int) $jugador['puntos']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="jugar.php">Volver a jugar</a></p>
    <p><a href="index.php">Cambiar de usuario</a></p>
</body>
</html>