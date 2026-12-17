<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if (!isset($_SESSION['id_prof'], $_SESSION['login'], $_SESSION['departamento'])) {
        header('Location: index.php');
        exit;
    }

    $idProfActual       = (int) $_SESSION['id_prof'];
    $loginActual        = $_SESSION['login'];
    $departamentoActual = $_SESSION['departamento'];

    $con = conectar();
    $profesores = obtenerOcupacionProfesores($con);
    mysqli_close($con);

    $maxReservas = 0;
    foreach ($profesores as $prof) {
        $total = (int) $prof['total_reservas'];
        if ($total > $maxReservas) {
            $maxReservas = $total;
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LabTurnos - Ocupación por profesor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .cabecera { margin: 14px 0 22px; line-height: 1.6; }
        table { border-collapse: collapse; margin-top: 14px; width: 700px; max-width: 100%; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #eef3f8; }
        .fila-actual { background-color: #fff8db; font-weight: bold; }
        .grafica { margin-top: 28px; max-width: 720px; }
        .fila-barra { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
        .etiqueta { width: 150px; flex-shrink: 0; }
        .pista { flex: 1; background-color: #eceff1; border-radius: 4px; height: 22px; overflow: hidden; }
        .barra { height: 100%; background-color: #1565c0; }
        .valor { width: 90px; text-align: right; flex-shrink: 0; }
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
    <h1>Ocupación por profesor</h1>

    <div class="cabecera">
        <div>Profesor conectado: <strong><?= htmlspecialchars($loginActual, ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars($departamentoActual, ENT_QUOTES, 'UTF-8') ?>)</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Profesor</th>
                <th>Departamento</th>
                <th>Total reservas</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($profesores as $prof): ?>
                <?php
                $idFila        = (int) $prof['id_prof'];
                $totalReservas = (int) $prof['total_reservas'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($prof['login'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($prof['departamento'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $totalReservas ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="grafica">
        <h2>Gráfica de reservas por profesor</h2>
        <?php foreach ($profesores as $prof): ?>
            <?php
            $totalReservas = (int) $prof['total_reservas'];
            $porcentaje = ($maxReservas > 0) ? (($totalReservas / $maxReservas) * 100) : 0;
            $porcentajeCss = round($porcentaje, 2);
            ?>
            <div class="fila-barra">
                <span class="etiqueta"><?= htmlspecialchars($prof['login'], ENT_QUOTES, 'UTF-8') ?></span>
                <div class="pista">
                    <div class="barra" style="width: <?= $porcentajeCss ?>%;"></div>
                </div>
                <span class="valor"><?= $totalReservas ?> <?= $totalReservas === 1 ? 'reserva' : 'reservas' ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="enlaces">
        <a href="mapa_aula.php">Volver al mapa del aula</a>
        <a href="logout.php">Cerrar sesión</a>
    </div>
</body>
</html>