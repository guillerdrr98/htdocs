<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if (!isset($_SESSION['id_exp'], $_SESSION['usuario'])) {
        header('Location: index.php');
        exit;
    }

    $idExpActual   = (int) $_SESSION['id_exp'];
    $usuarioActual = $_SESSION['usuario'];

    $con = conectar();
    $exploradores = obtenerClasificacionExploradores($con);
    mysqli_close($con);

    $maxBotin = 0;
    foreach ($exploradores as $exp) {
        $botinExp = (int) $exp['botin_total'];
        if ($botinExp > $maxBotin) {
            $maxBotin = $botinExp;
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MapaDAW - Clasificación de exploradores</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; margin-top: 16px; width: 640px; max-width: 100%; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #eef3f8; }
        .actual { background-color: #fff8db; font-weight: bold; }
        .grafica { margin-top: 28px; max-width: 720px; }
        .fila-barra { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
        .etiqueta { width: 130px; flex-shrink: 0; }
        .pista { flex: 1; background-color: #eceff1; border-radius: 4px; height: 22px; overflow: hidden; }
        .barra { height: 100%; background-color: #2e7d32; }
        .valor { width: 80px; text-align: right; flex-shrink: 0; }
        .enlaces { margin-top: 24px; display: flex; gap: 14px; flex-wrap: wrap; }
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
    <h1>Clasificación de exploradores</h1>
    <p>Explorador conectado: <strong><?= htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8') ?></strong></p>

    <table>
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Expediciones</th>
                <th>Botín total</th>
                <th>Media por expedición</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($exploradores as $exp): ?>
                <?php
                $idFila       = (int) $exp['id_exp'];
                $expediciones = (int) $exp['expediciones'];
                $botinTotal   = (int) $exp['botin_total'];
                $media        = ($expediciones > 0) ? ($botinTotal / $expediciones) : 0.0;
                ?>
                <tr>
                    <td><?= htmlspecialchars($exp['usuario'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $expediciones ?></td>
                    <td><?= $botinTotal ?></td>
                    <td><?= number_format($media, 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="grafica">
        <h2>Comparativa de botín total</h2>
        <?php foreach ($exploradores as $exp): ?>
            <?php
            $botinTotal = (int) $exp['botin_total'];
            $porcentaje = ($maxBotin > 0) ? (($botinTotal / $maxBotin) * 100) : 0;
            $porcentajeCss = round($porcentaje, 2);
            ?>
            <div class="fila-barra">
                <span class="etiqueta"><?= htmlspecialchars($exp['usuario'], ENT_QUOTES, 'UTF-8') ?></span>
                <div class="pista">
                    <div class="barra" style="width: <?= $porcentajeCss ?>%;"></div>
                </div>
                <span class="valor"><?= $botinTotal ?> pts</span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="enlaces">
        <a href="tablero.php">Nueva expedición</a>
        <a href="index.php">Cerrar sesión</a>
    </div>
</body>
</html>