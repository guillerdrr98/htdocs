<?php
    session_start();

    require_once 'config.php';
    require_once 'bd.php';

    $login = $_SESSION['login'];
    $nombre = $_SESSION['nombre'];

    $hayPartida = isset($_SESSION['creditos'], $_SESSION['tiradas']);
    $creditosFinales = $hayPartida ? (int) $_SESSION['creditos'] : CREDITOS_INICIALES;
    $tiradas = $hayPartida ? (int) $_SESSION['tiradas'] : 0;
    $balance = $creditosFinales - CREDITOS_INICIALES;

    if ($hayPartida) {
        $con = conectar();
        guardarPartida($con, $login, $tiradas, $balance);
        mysqli_close($con);

        unset($_SESSION['creditos'], $_SESSION['tiradas']);
    }

    if ($balance >= 0) {
        $resumenBalance = 'has ganado ' . $balance . ' créditos';
    } else {
        $resumenBalance = 'has perdido ' . abs($balance) . ' créditos';
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Fin de partida</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
    </style>
</head>
<body>
    <h1>Fin de partida</h1>
    <p>Jugador: <strong><?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></strong></p>
    <p>
        Has terminado con <?php echo $creditosFinales; ?> créditos: <?php echo htmlspecialchars($resumenBalance, ENT_QUOTES, 'UTF-8'); ?>.
    </p>
    <p><a href="estadisticas.php">Ver estadísticas</a></p>
</body>
</html>