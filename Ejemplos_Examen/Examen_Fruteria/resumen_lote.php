<?php
    session_start();
    require_once 'config.php';

    if (!isset($_SESSION['id_emp'], $_SESSION['usuario'], $_SESSION['turno'])) {
        header('Location: index.php');
        exit;
    }

    if (!isset($_SESSION['resumen_lote']) || !is_array($_SESSION['resumen_lote'])) {
        header('Location: preparar.php');
        exit;
    }

    $usuarioActual = $_SESSION['usuario'];
    $resumen = $_SESSION['resumen_lote'];

    $totalPedidos = (int) ($resumen['pedidos'] ?? 0);
    $totalKilos = (int) ($resumen['kilos'] ?? 0);
    $empleadoLote = (string) ($resumen['usuario'] ?? $usuarioActual);

    // Limpiamos las cajas y el resumen de sesión para evitar duplicados al recargar
    unset($_SESSION['cajas'], $_SESSION['resumen_lote']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Frutería - Resumen del lote</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .mensaje { background: #e8f5e9; border: 1px solid #2e7d32; padding: 14px; border-radius: 6px; max-width: 600px; }
        .enlaces { margin-top: 22px; display: flex; gap: 16px; flex-wrap: wrap; }
        .enlaces a { padding: 8px 14px; text-decoration: none; border: 1px solid #333; border-radius: 4px; color: #111; }
    </style>
</head>
<body>
    <h1>Lote registrado</h1>
    <p>Empleado conectado: <strong><?= htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8') ?></strong></p>

    <div class="mensaje">
        Se han grabado <?= $totalPedidos ?> pedidos (total <?= $totalKilos ?> kilos) por el empleado <?= htmlspecialchars($empleadoLote, ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div class="enlaces">
        <a href="index.php">Cerrar sesión (Volver al login)</a>
        <a href="preparar.php">Registrar nuevo lote</a>
        <a href="estadistica_empleados.php">Ver estadística global de empleados</a>
    </div>
</body>
</html>