<?php
    session_start();
    require_once 'bd.php';

    if (!isset($_SESSION['id_jugador'], $_SESSION['login'], $_SESSION['apodo'])) {
        header('Location: login.php');
        exit;
    }

    $idActual = (int) $_SESSION['id_jugador'];
    $apodo    = $_SESSION['apodo'];

    $con = conectar();
    $ranking = obtenerRanking($con);
    mysqli_close($con);

    $maxGanadas = 0;
    foreach ($ranking as $fila) {
        $ganadas = (int) ($fila['total_ganadas'] ?? 0);
        if ($ganadas > $maxGanadas) {
            $maxGanadas = $ganadas;
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BolaDAW - Ranking</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; margin: 16px 0; width: 720px; max-width: 100%; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #eef3f8; }
        .grafica { max-width: 720px; margin-top: 26px; }
        .fila-barra { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
        .etiqueta { width: 150px; flex-shrink: 0; }
        .pista { flex: 1; background-color: #eceff1; height: 22px; border-radius: 4px; overflow: hidden; }
        .barra { height: 100%; background-color: #1565c0; }
        .valor { width: 70px; text-align: right; flex-shrink: 0; font-weight: bold; }
        .enlaces { margin-top: 24px; display: flex; gap: 14px; flex-wrap: wrap; }
        .enlaces a {
            padding: 8px 14px;
            border: 1px solid #333;
            border-radius: 4px;
            text-decoration: none;
            color: #111;
        }
    </style>
</head>
<body>
    <h1>Ranking global</h1>
    <p>Jugador conectado: <strong><?= htmlspecialchars($apodo, ENT_QUOTES, 'UTF-8') ?></strong></p>

    <table>
        <thead>
            <tr>
                <th>Login</th>
                <th>Apodo</th>
                <th>Partidas jugadas</th>
                <th>Partidas ganadas</th>
                <th>Media de intentos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ranking as $fila): ?>
                <?php
                $totalPartidas = (int) ($fila['total_partidas'] ?? 0);
                $totalGanadas  = (int) ($fila['total_ganadas'] ?? 0);
                $mediaIntentos = (float) ($fila['media_intentos'] ?? 0);
                $mediaTexto    = $totalPartidas > 0
                    ? number_format($mediaIntentos, 2, ',', '.')
                    : '-';
                ?>
                <tr>
                    <td><?= htmlspecialchars($fila['login'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($fila['apodo'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $totalPartidas ?></td>
                    <td><?= $totalGanadas ?></td>
                    <td><?= $mediaTexto ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="grafica">
        <h2>Partidas ganadas por jugador</h2>
        <?php foreach ($ranking as $fila): ?>
            <?php
            $ganadas    = (int) ($fila['total_ganadas'] ?? 0);
            $porcentaje = ($maxGanadas > 0) ? round(($ganadas / $maxGanadas) * 100, 2) : 0;
            ?>
            <div class="fila-barra">
                <span class="etiqueta"><?= htmlspecialchars($fila['apodo'], ENT_QUOTES, 'UTF-8') ?></span>
                <div class="pista">
                    <div class="barra" style="width: <?= $porcentaje ?>%;"></div>
                </div>
                <span class="valor"><?= $ganadas ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="enlaces">
        <a href="preparar_juego.php">Jugar otra partida</a>
        <a href="login.php">Cerrar sesión</a>
    </div>
</body>
</html>