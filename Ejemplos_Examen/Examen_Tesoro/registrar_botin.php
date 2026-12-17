<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if (!isset($_SESSION['id_exp'], $_SESSION['usuario'])) {
        header('Location: index.php');
        exit;
    }

    if (!isset($_SESSION['botin'])) {
        header('Location: tablero.php');
        exit;
    }

    $idExp         = (int) $_SESSION['id_exp'];
    $usuarioActual = $_SESSION['usuario'];
    $botinObtenido = (int) $_SESSION['botin'];

    $con = conectar();
    $guardado = registrarExpedicion($con, $idExp, $botinObtenido);
    mysqli_close($con);
    $error = '';
    if (!$guardado) {
        $error = 'No se ha podido registrar el botín de la expedición.';
    } else {
        unset(
            $_SESSION['tablero'],
            $_SESSION['descubiertas'],
            $_SESSION['intentos'],
            $_SESSION['botin'],
            $_SESSION['cofre_hallado']
        );
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MapaDAW - Resumen de expedición</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .resumen {
            background: #e8f5e9;
            border: 1px solid #2e7d32;
            padding: 16px;
            border-radius: 6px;
            max-width: 560px;
            margin: 18px 0;
        }
        .error {
            background: #ffebee;
            border: 1px solid #c62828;
            color: #c62828;
            padding: 14px;
            border-radius: 6px;
            max-width: 560px;
            margin: 18px 0;
        }
        .enlaces { margin-top: 22px; display: flex; gap: 14px; flex-wrap: wrap; }
        .enlaces a {
            padding: 8px 14px;
            text-decoration: none;
            border: 1px solid #333;
            border-radius: 4px;
            color: #111;
        }
    </style>
</head>
<body>
    <h1>Expedición finalizada</h1>
    <p>Explorador conectado: <strong><?= htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8') ?></strong></p>

    <?php if ($error !== ''): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php else: ?>
        <div class="resumen">
            Has sumado <strong><?= $botinObtenido ?></strong> puntos a tu botín total.
        </div>
    <?php endif; ?>

    <div class="enlaces">
        <a href="tablero.php">Nueva expedición</a>
        <a href="clasificacion.php">Clasificación de exploradores</a>
    </div>
</body>
</html>