<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if (!isset($_SESSION['cod_tecnico'], $_SESSION['login'])) {
        header('Location: login.php');
        exit;
    }

    $codTecnicoActual = (int) $_SESSION['cod_tecnico'];
    $loginActual = $_SESSION['login'];

    $con = conectar();
    $cargaTecnicos = obtenerCargaTecnicos($con);
    mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Soporte - Carga de técnicos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; margin-top: 15px; width: 600px; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #eef3f8; }
        .grafica { margin-top: 25px; max-width: 720px; }
        .fila-barra { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .etiqueta-barra { width: 140px; }
        .barra { height: 22px; background-color: #1565c0; border-radius: 3px; }
        .barra.cero { width: 2px; background-color: #ccc; }
        .enlaces { margin-top: 24px; display: flex; gap: 16px; flex-wrap: wrap; }
        .enlaces a { padding: 8px 14px; text-decoration: none; border: 1px solid #333; border-radius: 4px; color: #111; }
    </style>
</head>
<body>
    <h1>Carga de trabajo por técnico</h1>
    <p>Técnico conectado: <strong><?= htmlspecialchars($loginActual, ENT_QUOTES, 'UTF-8') ?></strong></p>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Login</th>
                <th>Especialidad</th>
                <th>Total incidencias</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cargaTecnicos as $fila): ?>
                <?php
                $codFila = (int) $fila['cod_tecnico'];
                $totalIncFila = (int) $fila['total_incidencias'];
                ?>
                <tr>
                    <td><?= $codFila ?></td>
                    <td><?= htmlspecialchars($fila['login'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($fila['especialidad'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $totalIncFila ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="grafica">
        <h2>Gráfica de incidencias por técnico</h2>
        <?php foreach ($cargaTecnicos as $fila): ?>
            <?php
            $totalIncFila = (int) $fila['total_incidencias'];
            $anchoPx = $totalIncFila * 25;
            ?>
            <div class="fila-barra">
                <span class="etiqueta-barra">
                    <?= htmlspecialchars($fila['login'], ENT_QUOTES, 'UTF-8') ?>
                </span>
                <?php if ($totalIncFila > 0): ?>
                    <div class="barra" style="width: <?= $anchoPx ?>px;"></div>
                <?php else: ?>
                    <div class="barra cero"></div>
                <?php endif; ?>
                <span><?= $totalIncFila ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="enlaces">
        <a href="seleccion_equipos.php">Abrir otro parte</a>
        <a href="logout.php">Cambiar de técnico (Volver al login)</a>
    </div>
</body>
</html>