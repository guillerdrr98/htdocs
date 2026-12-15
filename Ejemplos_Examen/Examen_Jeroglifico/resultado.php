<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if(!isset($_SESSION['login'], $_SESSION['nombre'])) {
        header('Location: entrada.php');
        exit;
    }

    if(!isset($_SESSION['resultado_partida'])){
        header('Location: jeroglifico.php');
        exit;
    }

    $loginUsuario  = $_SESSION['login'];
    $nombreUsuario = $_SESSION['nombre'];
    $resultado     = $_SESSION['resultado_partida'];

    $acierto      = (bool)$resultado['acierto'];
    $intentos     = (int)$resultado['intentos'];
    $solucion     = (string)$resultado['solucion'];
    $deltaPuntos  = $acierto ? 2 : -1;

    // Guardamos en BD mediante función de bd.php
    $con = conectar();
    $actualizado = registrarResultado($con, $loginUsuario, $deltaPuntos, $intentos);
    $clasificacion = obtenerClasificacion($con);
    mysqli_close($con);

    // Limpiamos los datos de la partida para no duplicar al recargar
    // y para que al volver a jeroglifico.php salga un reto nuevo.
    unset(
        $_SESSION['reto'],
        $_SESSION['pistas_visibles'],
        $_SESSION['intentos'],
        $_SESSION['resultado_partida']
    );
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Jeroglífico - Resultado</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; margin-top: 15px; width: 480px; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #eef3f8; }
        .acierto { color: #2e7d32; font-weight: bold; }
        .fallo { color: #c62828; font-weight: bold; }
        .enlaces { margin-top: 20px; }
        .enlaces a { margin-right: 15px; }
    </style>
</head>
<body>
    <h1>Resultado del reto</h1>
    <p>Bienvenid@, <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></p>

    <?php if ($acierto): ?>
        <p class="acierto">
            ¡Acierto! Solución: <?= htmlspecialchars($solucion, ENT_QUOTES, 'UTF-8') ?>
            (<?= $intentos ?> <?= $intentos === 1 ? 'intento' : 'intentos' ?>).
            Se suman <?= $deltaPuntos ?> puntos.
        </p>
    <?php else: ?>
        <p class="fallo">
            Fallo tras <?= $intentos ?> <?= $intentos === 1 ? 'intento' : 'intentos' ?>.
            La solución era <?= htmlspecialchars($solucion, ENT_QUOTES, 'UTF-8') ?>.
            Variación de puntos: <?= $deltaPuntos ?>.
        </p>
    <?php endif; ?>

    <?php if (!$actualizado): ?>
        <p class="fallo">No se pudo actualizar la puntuación en la base de datos.</p>
    <?php endif; ?>

    <h2>Clasificación</h2>
    <table>
        <thead>
            <tr>
                <th>Jugador</th>
                <th>Puntos</th>
                <th>Intentos totales</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clasificacion as $fila): ?>
                <tr>
                    <td><?= htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $fila['puntos'] ?></td>
                    <td><?= (int) $fila['intentos_totales'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="enlaces">
        <a href="jeroglifico.php">Jugar otro reto</a>
        <a href="entrada.php">Volver al acceso</a>
    </div>
</body>
</html>