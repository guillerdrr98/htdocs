<?php
    session_start();
    require_once 'bd.php';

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

    $idJugador    = (int) $_SESSION['id_jugador'];
    $apodo        = $_SESSION['apodo'];
    $tablero      = $_SESSION['tablero'];
    $descubiertas = $_SESSION['descubiertas'];
    $intentos     = (int) $_SESSION['intentos'];
    $totalCasillas = count($tablero);
    $errorBd      = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['casilla'])) {
        $idx = filter_var($_POST['casilla'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => $totalCasillas - 1],
        ]);

        if ($idx !== false && !in_array($idx, $descubiertas, true)) {
            $descubiertas[] = $idx;
            $intentos++;

            $_SESSION['descubiertas'] = $descubiertas;
            $_SESSION['intentos']     = $intentos;

            if ($tablero[$idx] === 'bola') {
                $con = conectar();
                $guardado = registrarPartida($con, $totalCasillas, $intentos, 1, $idJugador);
                mysqli_close($con);

                if ($guardado) {
                    header('Location: resultado.php');
                    exit;
                }

                $errorBd = 'Has encontrado la bola, pero no se pudo registrar la partida en la base de datos.';
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BolaDAW - Jugar</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .cabecera { margin: 14px 0 20px; }
        .error { color: #c62828; font-weight: bold; margin: 12px 0; }
        .fila-tablero {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 20px 0;
        }
        .casilla-oculta {
            width: 100px;
            height: 100px;
            background-color: #111;
            color: #fff;
            border: 2px solid #444;
            border-radius: 6px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }
        .casilla-abierta {
            width: 100px;
            height: 100px;
            border: 2px solid #2e7d32;
            border-radius: 6px;
            padding: 6px;
            box-sizing: border-box;
            background-color: #f5f5f5;
        }
        .casilla-abierta img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .enlaces { margin-top: 24px; }
        .enlaces a { margin-right: 14px; }
    </style>
</head>
<body>
    <h1>Encuentra la bola</h1>

    <div class="cabecera">
        Jugador: <strong><?= htmlspecialchars($apodo, ENT_QUOTES, 'UTF-8') ?></strong> |
        Intentos realizados: <strong><?= $intentos ?></strong> |
        Casillas: <strong><?= $totalCasillas ?></strong>
    </div>

    <?php if ($errorBd !== ''): ?>
        <p class="error"><?= htmlspecialchars($errorBd, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div class="fila-tablero">
            <?php foreach ($tablero as $i => $valor): ?>
                <?php if (in_array($i, $descubiertas, true)): ?>
                    <?php $img = ($valor === 'bola') ? 'img/bola.png' : 'img/blank.jpg'; ?>
                    <div class="casilla-abierta">
                        <img src="<?= $img ?>" alt="<?= htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                <?php else: ?>
                    <button type="submit"
                            name="casilla"
                            value="<?= $i ?>"
                            class="casilla-oculta">
                        ?
                    </button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </form>

    <div class="enlaces">
        <a href="preparar_juego.php">Reiniciar / Elegir tablero</a>
        <a href="ranking.php">Ver ranking</a>
        <a href="logout.php">Cerrar sesión</a>
    </div>
</body>
</html>