<?php
session_start();

require_once 'config.php';

if (!isset($_SESSION['login'], $_SESSION['nombre'])) {
    $_SESSION['login'] = 'ana';
    $_SESSION['nombre'] = 'Ana García';
}

if (!isset($_SESSION['creditos'])) {
    $_SESSION['creditos'] = (int) CREDITOS_INICIALES;
}
if (!isset($_SESSION['tiradas'])) {
    $_SESSION['tiradas'] = 0;
}

$premios = [
    'cereza' => 2,
    'limon'  => 4,
    'uva'    => 6,
    'sandia' => 10,
];

function calcularPremio(array $tirada, array $premios): int
{
    $conteo = array_count_values($tirada);
    $max = max($conteo);

    if ($max === 3) {
        $fruta = array_search(3, $conteo, true);
        return isset($premios[$fruta]) ? (int) $premios[$fruta] : 0;
    }

    if ($max === 2) {
        return (int) PREMIO_PAREJA;
    }

    return 0;
}

$tirada = [];
$mensaje = '';
$claseMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tirar'])) {
    $creditosActuales = (int) $_SESSION['creditos'];
    $tiradasActuales = (int) $_SESSION['tiradas'];

    if ($creditosActuales > 0) {
        $creditosActuales -= 1;
        $tiradasActuales += 1;

        $frutas = array_keys($premios);
        $maxIndice = count($frutas) - 1;

        for ($i = 0; $i < (int) NUM_RODILLOS; $i++) {
            $tirada[] = $frutas[random_int(0, $maxIndice)];
        }

        $premio = calcularPremio($tirada, $premios);
        $creditosActuales += $premio;

        $_SESSION['creditos'] = $creditosActuales;
        $_SESSION['tiradas'] = $tiradasActuales;

        if (max(array_count_values($tirada)) === 3) {
            $mensaje = "¡TRES IGUALES! Ganas {$premio} créditos";
            $claseMensaje = 'gana';
        } elseif (max(array_count_values($tirada)) === 2) {
            $mensaje = 'Dos iguales: recuperas ' . PREMIO_PAREJA . ' crédito';
            $claseMensaje = 'pareja';
        } else {
            $mensaje = 'Sin premio';
            $claseMensaje = 'nada';
        }
    }
}

$creditosVista = (int) $_SESSION['creditos'];
$tiradasVista = (int) $_SESSION['tiradas'];
$sinCreditos = $creditosVista <= 0;
$mostrarCobrar = $tiradasVista > 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Partida</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .contenedor { display: flex; gap: 60px; align-items: flex-start; }
        .creditos { color: #1565c0; font-size: 20px; font-weight: bold; margin: 0; }
        .maquina { background: #263238; border-radius: 14px; padding: 16px; display: inline-flex; gap: 18px; margin-bottom: 12px; }
        .rodillo { background: #fff; border-radius: 8px; width: 140px; height: 136px;
                   display: flex; align-items: center; justify-content: center; }
        .rodillo img { width: 110px; height: 110px; }
        .premios { border-collapse: collapse; }
        .premios td { border: 1px solid #888; padding: 4px 12px; }
        .premios img { width: 32px; height: 32px; vertical-align: middle; }
        .gana { color: #2e7d32; } .pareja { color: #ef6c00; } .nada { color: #c62828; }
        .aviso { color: #c62828; font-weight: bold; }
        .nota { color: #555; font-size: 14px; margin-top: 16px; }
        form { display: inline; }
    </style>
</head>
<body>
    <div class="contenedor">
        <div>
            <h1>Bienvenido/a, <?php echo htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8'); ?></h1>

            <?php if (!empty($tirada)): ?>
                <div class="maquina">
                    <?php foreach ($tirada as $fruta): ?>
                        <div class="rodillo">
                            <img src="img/<?php echo htmlspecialchars($fruta, ENT_QUOTES, 'UTF-8'); ?>.png"
                                 alt="<?php echo htmlspecialchars($fruta, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($mensaje !== ''): ?>
                <h2 class="<?php echo $claseMensaje; ?>"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></h2>
            <?php endif; ?>

            <?php if ($sinCreditos): ?>
                <p class="aviso">Te has quedado sin créditos</p>
            <?php else: ?>
                <form method="post" action="jugar.php">
                    <input type="submit" name="tirar" value="TIRAR">
                </form>
            <?php endif; ?>

            <?php if ($mostrarCobrar): ?>
                <form method="post" action="guardar.php">
                    <input type="submit" name="cobrar" value="COBRAR">
                </form>
            <?php endif; ?>

            <p class="nota">
                (Cada tirada cuesta 1 crédito. Con 0 créditos termina la partida; COBRAR la termina
                en cualquier momento. Créditos y tiradas se guardan en la sesión)
            </p>
        </div>

        <div>
            <p class="creditos">Créditos: <?php echo $creditosVista; ?></p>
            <p>Tiradas: <?php echo $tiradasVista; ?></p>
            <h3>Tabla de premios</h3>
            <table class="premios">
                <?php foreach ($premios as $fruta => $puntos): ?>
                    <tr>
                        <td>
                            <img src="img/<?php echo htmlspecialchars($fruta, ENT_QUOTES, 'UTF-8'); ?>.png"
                                 alt="<?php echo htmlspecialchars($fruta, ENT_QUOTES, 'UTF-8'); ?>"> × <?php echo NUM_RODILLOS; ?>
                        </td>
                        <td><strong><?php echo (int) $puntos; ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td>Dos iguales</td>
                    <td><strong><?php echo PREMIO_PAREJA; ?></strong></td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>