<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if (!isset($_SESSION['id_emp'], $_SESSION['usuario'], $_SESSION['turno'])) {
        header('Location: index.php');
        exit;
    }

    $idEmpActual   = (int) $_SESSION['id_emp'];
    $usuarioActual = $_SESSION['usuario'];
    $turnoActual   = $_SESSION['turno'];

    $con = conectar();
    $estadisticas = obtenerEstadisticaEmpleados($con);
    mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Frutería - Estadística de empleados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; margin-top: 15px; width: 540px; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #eef3f8; }
        .actual { background-color: #fff8db; font-weight: bold; }
        .grafica { margin-top: 25px; max-width: 700px; }
        .fila-barra { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .etiqueta-barra { width: 150px; }
        .barra { height: 22px; background-color: #2e7d32; border-radius: 3px; }
        .barra.cero { width: 2px; background-color: #ccc; }
        .enlaces { margin-top: 24px; display: flex; gap: 16px; flex-wrap: wrap; }
        .enlaces a { padding: 8px 14px; text-decoration: none; border: 1px solid #333; border-radius: 4px; color: #111; }
    </style>
</head>
<body>
    <h1>Estadística global de empleados</h1>
    <p>
        Empleado conectado: <strong><?= htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8') ?></strong>
        (Turno: <?= htmlspecialchars($turnoActual, ENT_QUOTES, 'UTF-8') ?>)
    </p>

    <table style="border: 1px solid black;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Empleado</th>
                <th>Turno</th>
                <th>Total pedidos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($estadisticas as $fila): ?>
                <?php
                $idFila = (int) $fila['id_emp'];
                $totalPedidosFila = (int) $fila['total_pedidos'];
                ?>
                <tr>
                    <td><?= $idFila ?></td>
                    <td><?= htmlspecialchars($fila['usuario'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($fila['turno'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $totalPedidosFila ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="grafica">
        <h2>Gráfica de pedidos por empleado</h2>
        <?php foreach ($estadisticas as $fila): ?>
            <?php
            $totalPedidosFila = (int) $fila['total_pedidos'];
            $anchoPx = $totalPedidosFila * 25;
            ?>
            <div class="fila-barra">
                <span class="etiqueta-barra">
                    <?= htmlspecialchars($fila['usuario'], ENT_QUOTES, 'UTF-8') ?>
                </span>
                <?php if ($totalPedidosFila > 0): ?>
                    <div class="barra" style="width: <?= $anchoPx ?>px;"></div>
                <?php else: ?>
                    <div class="barra cero"></div>
                <?php endif; ?>
                <span><?= $totalPedidosFila ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="enlaces">
        <a href="preparar.php">Registrar nuevo lote</a>
        <a href="index.php">Volver al login</a>
    </div>
</body>
</html>