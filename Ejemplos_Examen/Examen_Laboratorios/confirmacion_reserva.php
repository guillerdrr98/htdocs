<?php
    session_start();
    require_once 'config.php';

    if (!isset($_SESSION['id_prof'], $_SESSION['login'], $_SESSION['departamento'])) {
        header('Location: index.php');
        exit;
    }

    if (!isset($_SESSION['ultima_reserva']) || !is_array($_SESSION['ultima_reserva']) || count($_SESSION['ultima_reserva']) === 0) {
        header('Location: mapa_aula.php');
     exit;
    }

    $loginActual        = $_SESSION['login'];
    $departamentoActual = $_SESSION['departamento'];
    $reservasConfirmadas = $_SESSION['ultima_reserva'];

    // Actualizar los puestos seleccionados en sesión para limpiar la selección y evitar duplicados al recargar
    if (isset($_SESSION['puestos_aula']) && is_array($_SESSION['puestos_aula'])) {
        foreach ($_SESSION['puestos_aula'] as $numPuesto => $estado) {
            if ($estado === 'seleccionado') {
                $_SESSION['puestos_aula'][$numPuesto] = 'ocupado';
            }
        }
    }

    // Borrar el resumen temporal de sesión para que al recargar no se duplique
    unset($_SESSION['ultima_reserva']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LabTurnos - Confirmación de reserva</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .cabecera { margin: 14px 0 22px; line-height: 1.6; }
        .ok {
            background-color: #e8f5e9;
            border: 1px solid #2e7d32;
            color: #1b5e20;
            padding: 12px 16px;
            border-radius: 6px;
            max-width: 680px;
            margin-bottom: 18px;
            font-weight: bold;
        }
        table { border-collapse: collapse; margin-top: 12px; width: 680px; max-width: 100%; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #eef3f8; }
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
    <h1>Reservas confirmadas</h1>

    <div class="cabecera">
        <div>Profesor: <strong><?= htmlspecialchars($loginActual, ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars($departamentoActual, ENT_QUOTES, 'UTF-8') ?>)</div>
    </div>

    <div class="ok">Las asignaciones se han registrado correctamente en el laboratorio.</div>

    <table>
        <thead>
            <tr>
                <th>Puesto</th>
                <th>Alumno</th>
                <th>Módulo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservasConfirmadas as $fila): ?>
                <tr>
                    <td>Puesto <?= (int) $fila['num_puesto'] ?></td>
                    <td><?= htmlspecialchars($fila['alumno'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($fila['modulo'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="enlaces">
        <a href="mapa_aula.php">Volver al mapa del aula</a>
        <a href="ocupacion_profesores.php">Ver ocupación por profesor</a>
        <a href="index.php">Cerrar sesión</a>
    </div>
</body>
</html>