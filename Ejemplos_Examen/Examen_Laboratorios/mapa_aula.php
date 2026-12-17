<?php
    session_start();
    require_once 'config.php';

    if (!isset($_SESSION['id_prof'], $_SESSION['login'], $_SESSION['departamento'])) {
        header('Location: index.php');
        exit;
    }

    $loginActual        = $_SESSION['login'];
    $departamentoActual = $_SESSION['departamento'];
    $maxSeleccionados   = 5;

    $imagenesEstado = [
        'libre'       => 'img/puesto_libre.png',
        'seleccionado'=> 'img/puesto_seleccionado.png',
        'averiado'    => 'img/puesto_averiado.png',
        'ocupado'     => 'img/puesto_ocupado.png',
    ];

    // Inicializar los 10 puestos (claves del 1 al 10) solo la primera vez en sesión
    if (!isset($_SESSION['puestos_aula']) || !is_array($_SESSION['puestos_aula']) || count($_SESSION['puestos_aula']) !== 10) {
        $estados = array_fill(1, 10, 'libre');
        $puestosDisponibles = range(1, 10);
        shuffle($puestosDisponibles);

        $averiados = array_slice($puestosDisponibles, 0, 2);
        foreach ($averiados as $numAveriado) {
            $estados[$numAveriado] = 'averiado';
        }

        $_SESSION['puestos_aula'] = $estados;
    }

    $puestos = $_SESSION['puestos_aula'];
    $aviso = '';

    $contarSeleccionados = static function (array $mapaPuestos): int {
        $total = 0;
        foreach ($mapaPuestos as $estado) {
            if ($estado === 'seleccionado') {
                $total++;
            }
        }
        return $total;
    };

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['puesto'])) {
        $numPuesto = filter_var($_POST['puesto'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 10],
        ]);

        if ($numPuesto !== false && isset($puestos[$numPuesto])) {
            $estadoActual = $puestos[$numPuesto];
            $totalSel = $contarSeleccionados($puestos);

            if ($estadoActual === 'seleccionado') {
                $puestos[$numPuesto] = 'libre';
                $_SESSION['puestos_aula'] = $puestos;
            } elseif ($estadoActual === 'libre') {
                if ($totalSel < $maxSeleccionados) {
                    $puestos[$numPuesto] = 'seleccionado';
                    $_SESSION['puestos_aula'] = $puestos;
                } else {
                    $aviso = 'Solo puedes seleccionar un máximo de ' . $maxSeleccionados . ' puestos a la vez.';
                }
            }
        }
    }

    $seleccionadosCount = $contarSeleccionados($puestos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LabTurnos - Mapa del aula</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .cabecera { display: flex; gap: 24px; flex-wrap: wrap; margin: 16px 0; }
        .grid-puestos {
            display: grid;
            grid-template-columns: repeat(5, 120px);
            gap: 12px;
            margin: 20px 0;
        }
        .puesto-btn {
            width: 120px;
            padding: 8px;
            border: 2px solid #555;
            border-radius: 6px;
            background: #fafafa;
            cursor: pointer;
            text-align: center;
        }
        .puesto-btn:disabled { cursor: not-allowed; opacity: 0.85; }
        .puesto-btn img {
            width: 72px;
            height: 72px;
            object-fit: contain;
            display: block;
            margin: 0 auto 6px;
        }
        .aviso { color: #b71c1c; font-weight: bold; margin: 12px 0; }
        .acciones { margin-top: 20px; }
        .btn-asignar {
            display: inline-block;
            padding: 10px 18px;
            background-color: #1565c0;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Mapa del aula</h1>

    <div class="cabecera">
        <span>Profesor: <strong><?= htmlspecialchars($loginActual, ENT_QUOTES, 'UTF-8') ?></strong></span>
        <span>Departamento: <strong><?= htmlspecialchars($departamentoActual, ENT_QUOTES, 'UTF-8') ?></strong></span>
        <span>Puestos seleccionados: <strong><?= $seleccionadosCount ?></strong> / <?= $maxSeleccionados ?></span>
    </div>

    <?php if ($aviso !== ''): ?>
        <p class="aviso"><?= htmlspecialchars($aviso, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div class="grid-puestos">
            <?php for ($num = 1; $num <= 10; $num++): ?>
                <?php
                $estado = $puestos[$num] ?? 'libre';
                $rutaImg = $imagenesEstado[$estado] ?? $imagenesEstado['libre'];
                $bloqueado = ($estado === 'averiado' || $estado === 'ocupado');
                ?>
                <button type="submit"
                        name="puesto"
                        value="<?= $num ?>"
                        class="puesto-btn"
                        <?= $bloqueado ? 'disabled' : '' ?>>
                    <img src="<?= htmlspecialchars($rutaImg, ENT_QUOTES, 'UTF-8') ?>"
                         alt="Puesto <?= $num ?> (<?= htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') ?>)">
                    <span>Puesto <?= $num ?></span>
                </button>
            <?php endfor; ?>
        </div>
    </form>

    <?php if ($seleccionadosCount >= 1): ?>
        <div class="acciones">
            <a href="asignar_alumnos.php" class="btn-asignar">ASIGNAR ALUMNOS</a>
        </div>
    <?php endif; ?>
</body>
</html>