<?php
    session_start();

    if (!isset($_SESSION['id_jugador'], $_SESSION['login'], $_SESSION['apodo'])) {
        header('Location: login.php');
        exit;
    }

    $apodo = $_SESSION['apodo'];
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $numCasillas = filter_var($_POST['num_casillas'] ?? null, FILTER_VALIDATE_INT);

        if ($numCasillas !== 6 && $numCasillas !== 8) {
            $error = 'Selecciona un tablero de 6 o de 8 casillas.';
        } else {
            $tablero = array_fill(0, $numCasillas - 1, 'blank');
            $tablero[] = 'bola';
            shuffle($tablero);

            $_SESSION['tablero']      = $tablero;
            $_SESSION['descubiertas'] = [];
            $_SESSION['intentos']     = 0;

            header('Location: jugar.php');
            exit;
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BolaDAW - Preparar juego</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .error { color: #c62828; font-weight: bold; }
        .enlaces { margin-top: 20px; }
        .enlaces a { margin-right: 14px; }
    </style>
</head>
<body>
    <h1>Hola, <?= htmlspecialchars($apodo, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Elige el tamaño del tablero para comenzar:</p>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label>
                <input type="radio" name="num_casillas" value="6" checked> 6 casillas
            </label>
            <label>
                <input type="radio" name="num_casillas" value="8"> 8 casillas
            </label>
        </p>
        <p>
            <input type="submit" value="INICIAR PARTIDA">
        </p>
    </form>

    <p class="enlaces">
        <a href="ranking.php">Ver ranking</a>
        <a href="logout.php">Cerrar sesión</a>
    </p>
</body>
</html>