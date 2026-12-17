<?php
    session_start();
    require_once 'config.php';

    if (!isset($_SESSION['id_exp'], $_SESSION['usuario'])) {
        header('Location: index.php');
        exit;
    }

    $usuarioActual = $_SESSION['usuario'];
    $maxIntentos   = 4;

    $valoresCasilla = [
        'cofre.png'  => 10,
        'moneda.png' => 3,
        'agua.png'   => 0,
    ];

    // Inicializar tablero en sesión solo al empezar la expedición
    if (
        !isset($_SESSION['tablero'], $_SESSION['descubiertas'], $_SESSION['intentos'], $_SESSION['botin'])
        || !is_array($_SESSION['tablero'])
        || count($_SESSION['tablero']) !== 9
    ) {
        $mapa = [
            'cofre.png',
            'moneda.png', 'moneda.png', 'moneda.png',
            'agua.png', 'agua.png', 'agua.png', 'agua.png', 'agua.png',
        ];
        shuffle($mapa);

        $_SESSION['tablero']      = $mapa;
        $_SESSION['descubiertas'] = array_fill(0, 9, false);
        $_SESSION['intentos']     = $maxIntentos;
        $_SESSION['botin']        = 0;
        $_SESSION['cofre_hallado'] = false;
    }

    $tablero      = $_SESSION['tablero'];
    $descubiertas = $_SESSION['descubiertas'];
    $intentos     = (int) $_SESSION['intentos'];
    $botin        = (int) $_SESSION['botin'];
    $cofreHallado = (bool) ($_SESSION['cofre_hallado'] ?? false);
    $partidaTerminada = ($intentos <= 0 || $cofreHallado);

    // Procesar levantamiento de casilla
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['casilla']) && !$partidaTerminada) {
        $idx = filter_var($_POST['casilla'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 8],
        ]);

        if ($idx !== false && !$descubiertas[$idx]) {
            $descubiertas[$idx] = true;
            $tipo = $tablero[$idx];
            $puntos = $valoresCasilla[$tipo] ?? 0;

            $botin += $puntos;
            $intentos--;

            if ($tipo === 'cofre.png') {
                $cofreHallado = true;
            }

            $_SESSION['descubiertas']  = $descubiertas;
            $_SESSION['botin']         = $botin;
            $_SESSION['intentos']      = $intentos;
            $_SESSION['cofre_hallado'] = $cofreHallado;
            $partidaTerminada = ($intentos <= 0 || $cofreHallado);
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MapaDAW - Tablero de expedición</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .estado { display: flex; gap: 24px; margin: 16px 0; flex-wrap: wrap; }
        .grid-3x3 {
            display: grid;
            grid-template-columns: repeat(3, 110px);
            gap: 10px;
            margin: 20px 0;
        }
        .casilla-btn {
            width: 110px;
            height: 110px;
            padding: 6px;
            border: 2px solid #444;
            border-radius: 6px;
            background: #f5f5f5;
            cursor: pointer;
        }
        .casilla-btn:disabled { cursor: default; opacity: 0.9; }
        .casilla-btn img, .casilla-descubierta img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .casilla-descubierta {
            width: 110px;
            height: 110px;
            padding: 6px;
            border: 2px solid #2e7d32;
            border-radius: 6px;
            background: #e8f5e9;
            box-sizing: border-box;
        }
        .btn-finalizar {
            display: inline-block;
            padding: 10px 18px;
            background: #1565c0;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        .aviso { margin: 14px 0; font-weight: bold; color: #1b5e20; }
    </style>
</head>
<body>
    <h1>Expedición en curso</h1>

    <div class="estado">
        <span>Explorador: <strong><?= htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8') ?></strong></span>
        <span>Intentos restantes: <strong><?= $intentos ?></strong> de <?= $maxIntentos ?></span>
        <span>Botín actual: <strong><?= $botin ?></strong> pts</span>
    </div>

    <?php if ($cofreHallado): ?>
        <p class="aviso">¡Has encontrado el cofre (+10 pts)! La expedición ha concluido.</p>
    <?php elseif ($intentos <= 0): ?>
        <p class="aviso">Has agotado los intentos disponibles. Finaliza la expedición para guardar tu botín.</p>
    <?php endif; ?>

    <form method="post" action="">
        <div class="grid-3x3">
            <?php for ($i = 0; $i < 9; $i++): ?>
                <?php if ($descubiertas[$i]): ?>
                    <div class="casilla-descubierta">
                        <img src="img/<?= htmlspecialchars($tablero[$i], ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($tablero[$i], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                <?php else: ?>
                    <button type="submit"
                            name="casilla"
                            value="<?= $i ?>"
                            class="casilla-btn"
                            <?= $partidaTerminada ? 'disabled' : '' ?>>
                        <img src="img/oculta.jpg" alt="Casilla oculta <?= $i + 1 ?>">
                    </button>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </form>

    <?php if ($partidaTerminada): ?>
        <p>
            <a class="btn-finalizar" href="registrar_botin.php">FINALIZAR EXPEDICIÓN</a>
        </p>
    <?php endif; ?>
</body>
</html>