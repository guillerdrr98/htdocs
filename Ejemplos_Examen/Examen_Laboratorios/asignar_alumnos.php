<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if (!isset($_SESSION['id_prof'], $_SESSION['login'], $_SESSION['departamento'])) {
        header('Location: index.php');
        exit;
    }

    $puestosAula = $_SESSION['puestos_aula'] ?? [];
    $puestosSeleccionados = [];

    if (is_array($puestosAula)) {
        foreach ($puestosAula as $numPuesto => $estado) {
            if ($estado === 'seleccionado') {
                $puestosSeleccionados[] = (int) $numPuesto;
            }
        }
    }

    if (count($puestosSeleccionados) === 0) {
        header('Location: mapa_aula.php');
        exit;
    }

    $idProf             = (int) $_SESSION['id_prof'];
    $loginActual        = $_SESSION['login'];
    $departamentoActual = $_SESSION['departamento'];
    $modulosPermitidos  = ['DWES', 'DWEC', 'DIW', 'DAW'];

    $alumnosPost = [];
    $modulosPost = [];
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $datosValidos = true;
        $reservasPreparadas = [];

        foreach ($puestosSeleccionados as $numPuesto) {
            $nombreAlumno = trim($_POST['alumno'][$numPuesto] ?? '');
            $moduloElegido = $_POST['modulo'][$numPuesto] ?? 'DWES';

            $alumnosPost[$numPuesto] = $nombreAlumno;
            $modulosPost[$numPuesto] = in_array($moduloElegido, $modulosPermitidos, true) ? $moduloElegido : 'DWES';

            if ($nombreAlumno === '') {
                $datosValidos = false;
            } else {
                $reservasPreparadas[] = [
                    'num_puesto' => $numPuesto,
                    'alumno'     => $nombreAlumno,
                    'modulo'     => $modulosPost[$numPuesto],
                ];
            }
        }

        if (!$datosValidos) {
            $error = 'Debes indicar el nombre del alumno en todos los puestos seleccionados.';
        } else {
            $con = conectar();
            $todoInsertado = true;

            foreach ($reservasPreparadas as $item) {
                if (!insertarReserva($con, $item['num_puesto'], $item['alumno'], $item['modulo'], $idProf)) {
                    $todoInsertado = false;
                    break;
                }
            }

            mysqli_close($con);

            if ($todoInsertado) {
                $_SESSION['ultima_reserva'] = $reservasPreparadas;
                header('Location: confirmacion_reserva.php');
                exit;
            }

            $error = 'Error al guardar las reservas en la base de datos.';
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LabTurnos - Asignar alumnos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .cabecera { margin: 14px 0 22px; line-height: 1.6; }
        table { border-collapse: collapse; margin-top: 12px; width: 680px; max-width: 100%; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #eef3f8; }
        input[type="text"], select { width: 100%; padding: 6px; box-sizing: border-box; }
        .error { color: #c62828; font-weight: bold; margin: 12px 0; }
        .acciones { margin-top: 20px; display: flex; gap: 14px; align-items: center; }
        .btn-guardar {
            padding: 10px 18px;
            background-color: #2e7d32;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }
        .enlace-volver { text-decoration: none; color: #1565c0; }
    </style>
</head>
<body>
    <h1>Asignación de alumnos a puestos</h1>

    <div class="cabecera">
        <div>Profesor: <strong><?= htmlspecialchars($loginActual, ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars($departamentoActual, ENT_QUOTES, 'UTF-8') ?>)</div>
        <div>Puestos seleccionados: <strong><?= implode(', ', $puestosSeleccionados) ?></strong></div>
    </div>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <table>
            <thead>
                <tr>
                    <th>Puesto</th>
                    <th>Nombre del alumno</th>
                    <th>Módulo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($puestosSeleccionados as $numPuesto): ?>
                    <?php
                    $valorAlumno = $alumnosPost[$numPuesto] ?? '';
                    $valorModulo = $modulosPost[$numPuesto] ?? 'DWES';
                    ?>
                    <tr>
                        <td>Puesto <?= $numPuesto ?></td>
                        <td>
                            <input type="text"
                                   name="alumno[<?= $numPuesto ?>]"
                                   value="<?= htmlspecialchars($valorAlumno, ENT_QUOTES, 'UTF-8') ?>">
                        </td>
                        <td>
                            <select name="modulo[<?= $numPuesto ?>]">
                                <?php foreach ($modulosPermitidos as $mod): ?>
                                    <option value="<?= htmlspecialchars($mod, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= ($valorModulo === $mod) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($mod, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="acciones">
            <button type="submit" class="btn-guardar">GUARDAR RESERVAS</button>
            <a href="mapa_aula.php" class="enlace-volver">Volver al mapa del aula</a>
        </div>
    </form>
</body>
</html>