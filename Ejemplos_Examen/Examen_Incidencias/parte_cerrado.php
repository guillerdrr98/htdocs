<?php
    session_start();
    require_once 'config.php';

    if (!isset($_SESSION['cod_tecnico'], $_SESSION['login'])) {
        header('Location: login.php');
        exit;
    }

    if (!isset($_SESSION['resumen_parte']) || !is_array($_SESSION['resumen_parte'])) {
        header('Location: seleccion_equipos.php');
        exit;
    }

    $loginActual = $_SESSION['login'];
    $resumen = $_SESSION['resumen_parte'];

    $totalAverias = (int) ($resumen['total'] ?? 0);
    $totalAltas = (int) ($resumen['altas'] ?? 0);
    $loginAveria = (string) ($resumen['login'] ?? $loginActual);

    // Limpiamos las averías y el resumen de sesión para evitar duplicados al recargar
    unset($_SESSION['equipos'], $_SESSION['resumen_parte']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Soporte - Resumen de averías</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .mensaje { background: #e8f5e9; border: 1px solid #2e7d32; padding: 14px; border-radius: 6px; max-width: 600px; }
        .enlaces { margin-top: 22px; display: flex; gap: 16px; flex-wrap: wrap; }
        .enlaces a { padding: 8px 14px; text-decoration: none; border: 1px solid #333; border-radius: 4px; color: #111; }
    </style>
</head>
<body>
    <h1>Parte cerrado</h1>
    <p>Tecnico conectado: <strong><?= htmlspecialchars($loginActual, ENT_QUOTES, 'UTF-8') ?></strong></p>

    <div class="mensaje">
        Se han grabado <?= $totalAverias ?> averías (<?= $totalAltas ?> de urgencia alta) por el técnico <?= htmlspecialchars($loginAveria, ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div class="enlaces">
        <a href="login.php">Cambiar de técnico (Volver al login)</a>
        <a href="seleccion_equipos.php">Abrir otro parte</a>
        <a href="carga_tecnicos.php">Ver carga de trabajo por técnico</a>
    </div>
</body>
</html>