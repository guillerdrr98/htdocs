<?php
    session_start();

    if (!isset($_SESSION['id_jugador'], $_SESSION['login'], $_SESSION['apodo'])) {
        header('Location: login.php');
        exit;
    }

    if (
        !isset($_SESSION['tablero'], $_SESSION['descubiertas'], $_SESSION['intentos'])
        || !is_array($_SESSION['tablero'])
        || !is_array($_SESSION['descubiertas'])
        || count($_SESSION['tablero']) === 0
    ) {
        header('Location: preparar_juego.php');
        exit;
    }

    $apodo        = $_SESSION['apodo'];
    $tablero      = $_SESSION['tablero'];
    $descubiertas = $_SESSION['descubiertas'];
    $intentos     = (int) $_SESSION['intentos'];

    // Limpiar solo los datos de la partida actual para evitar duplicados al recargar
    unset($_SESSION['tablero'], $_SESSION['descubiertas'], $_SESSION['intentos']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BolaDAW - Resultado</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .resumen { font-size: 18px; margin: 16px 0 22px; }
        .fila-tablero {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 20px 0;
        }
        .casilla {
            width: 110px;
            padding: 8px;
            border: 2px solid #999;
            border-radius: 6px;
            box-sizing: border-box;
            text-align: center;
            background-color: #f5f5f5;
        }
        .casilla.abierta { border-color: #1565c0; background-color: #e3f2fd; }
        .casilla.bola { border-color: #2e7d32; background-color: #e8f5e9; font-weight: bold; }
        .casilla img {
            width: 84px;
            height: 84px;
            object-fit: contain;
            display: block;
            margin: 0 auto 6px;
        }
        .enlaces { margin-top: 24px; display: flex; gap: 16px; flex-wrap: wrap; }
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
    <h1>¡Partida completada!</h1>

    <p class="resumen">
        Jugador: <strong><?= htmlspecialchars($apodo, ENT_QUOTES, 'UTF-8') ?></strong> —
        Has encontrado la bola en <strong><?= $intentos ?></strong>
        <?= $intentos === 1 ? 'intento' : 'intentos' ?>.
    </p>

    <div class="fila-tablero">
        <?php foreach ($tablero as $i => $valor): ?>
            <?php
            $fueAbierta = in_array($i, $descubiertas, true);
            $esBola     = ($valor === 'bola');
            $img        = $esBola ? 'img/bola.png' : 'img/blank.jpg';

            $clases = 'casilla';
            if ($esBola) {
                $clases .= ' bola';
            } elseif ($fueAbierta) {
                $clases .= ' abierta';
            }

            if ($esBola) {
                $estadoTexto = 'Bola encontrada';
            } elseif ($fueAbierta) {
                $estadoTexto = 'Abierta';
            } else {
                $estadoTexto = 'Sin abrir';
            }
            ?>
            <div class="<?= $clases ?>">
                <img src="<?= $img ?>" alt="<?= htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') ?>">
                <div>Casilla <?= $i ?></div>
                <small><?= $estadoTexto ?></small>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="enlaces">
        <a href="preparar_juego.php">Jugar otra partida</a>
        <a href="ranking.php">Ver ranking de jugadores</a>
        <a href="logout.php">Cerrar sesión</a>
    </div>
</body>
</html>