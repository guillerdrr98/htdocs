<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if (!isset($_SESSION['cod_tecnico'], $_SESSION['login'])) {
        header('Location: login.php');
        exit;
    }

    if (empty($_SESSION['equipos']) || !is_array($_SESSION['equipos'])) {
        header('Location: seleccion_equipos.php');
        exit;
    }

    $equipos = $_SESSION['equipos'];
    $totalIncidencias = count($equipos);
    $codTecnico = (int) $_SESSION['cod_tecnico'];
    $loginTecnico = $_SESSION['login'];

    $nivelesUrgencia = [
        1 => 'Baja',
        2 => 'Media',
        3 => 'Alta',
    ];

    $aulas = $_POST['aula'] ?? [];
    $descripciones = $_POST['equipo'] ?? [];
    $urgencias = $_POST['urgencia'] ?? [];
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        for ($i = 0; $i < $totalIncidencias; $i++) {
            $aulaVal = trim($aulas[$i] ?? '');
            $equipoVal = trim($descripciones[$i] ?? '');
            $urgVal = (int) ($urgencias[$i] ?? 2);

            if ($aulaVal === '' || $equipoVal === '') {
                $error = 'Debes rellenar el aula y la descripción del equipo en todas las incidencias.';
                break;
            }

            if (!array_key_exists($urgVal, $nivelesUrgencia)) {
                $urgVal = 2;
            }
        }

        if ($error === '') {
            $con = conectar();
            $altas = 0;

            for ($i = 0; $i < $totalIncidencias; $i++) {
                $aulaVal = trim($aulas[$i]);
                $equipoVal = trim($descripciones[$i]);
                $urgVal = (int) ($urgencias[$i] ?? 2);
                if (!array_key_exists($urgVal, $nivelesUrgencia)) {
                    $urgVal = 2;
                }

                if (!insertarIncidencia($con, $aulaVal, $equipoVal, $urgVal, $codTecnico)) {
                    $error = 'Error al grabar una de las incidencias en la base de datos.';
                    break;
                }

                if ($urgVal === 3) {
                    $altas++;
                }
            }

            mysqli_close($con);

            if ($error === '') {
                $_SESSION['resumen_parte'] = [
                    'total' => $totalIncidencias,
                    'altas' => $altas,
                    'login' => $loginTecnico,
                ];
                header('Location: parte_cerrado.php');
                exit;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Soporte - Parte de averías</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .bloque { border: 1px solid #bbb; padding: 14px; margin-bottom: 16px; border-radius: 6px; max-width: 520px; }
        .bloque img { width: 64px; height: 64px; object-fit: contain; vertical-align: middle; margin-right: 10px; }
        label { display: inline-block; width: 145px; margin-top: 8px; }
        .error { color: #c62828; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Parte de averías</h1>
    <p>Técnico conectado: <strong><?= htmlspecialchars($loginTecnico, ENT_QUOTES, 'UTF-8') ?></strong> | Incidencias a registrar: <strong><?= $totalIncidencias ?></strong></p>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <?php for ($i = 0; $i < $totalIncidencias; $i++): ?>
            <?php
            $aulaActual = trim($aulas[$i] ?? '');
            $equipoActual = trim($descripciones[$i] ?? '');
            $urgActual = (int) ($urgencias[$i] ?? 2);
            if (!array_key_exists($urgActual, $nivelesUrgencia)) {
                $urgActual = 2;
            }
            ?>
            <div class="bloque">
                <h2>
                    <img src="img/<?= htmlspecialchars($equipos[$i], ENT_QUOTES, 'UTF-8') ?>" alt="Equipo <?= $i + 1 ?>">
                    INCIDENCIA <?= $i + 1 ?>
                </h2>
                <p>
                    <label for="aula_<?= $i ?>">Aula:</label>
                    <input type="text" name="aula[<?= $i ?>]" id="aula_<?= $i ?>" maxlength="15"
                           value="<?= htmlspecialchars($aulaActual, ENT_QUOTES, 'UTF-8') ?>">
                </p>
                <p>
                    <label for="equipo_<?= $i ?>">Descripción equipo:</label>
                    <input type="text" name="equipo[<?= $i ?>]" id="equipo_<?= $i ?>" maxlength="25"
                           value="<?= htmlspecialchars($equipoActual, ENT_QUOTES, 'UTF-8') ?>">
                </p>
                <p>
                    <label for="urgencia_<?= $i ?>">Nivel urgencia:</label>
                    <select name="urgencia[<?= $i ?>]" id="urgencia_<?= $i ?>">
                        <?php foreach ($nivelesUrgencia as $valor => $etiqueta): ?>
                            <option value="<?= $valor ?>" <?= ($valor === $urgActual) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>
            </div>
        <?php endfor; ?>

        <p>
            <button type="submit">GRABAR PARTE</button>
            <a href="seleccion_equipos.php">Volver a selección</a>
        </p>
    </form>
</body>
</html>