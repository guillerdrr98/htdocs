<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if (!isset($_SESSION['id_emp'], $_SESSION['usuario'], $_SESSION['turno'])) {
        header('Location: index.php');
        exit;
    }

    if (empty($_SESSION['cajas']) || !is_array($_SESSION['cajas'])) {
        header('Location: preparar.php');
        exit;
    }

    $cajas = $_SESSION['cajas'];
    $totalLineas = count($cajas);
    $idEmp = (int) $_SESSION['id_emp'];
    $usuario = $_SESSION['usuario'];

    $clientes = $_POST['cliente'] ?? [];
    $productos = $_POST['producto'] ?? [];
    $kilos = $_POST['kilos'] ?? [];
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        for ($i = 0; $i < $totalLineas; $i++) {
            $cli = trim($clientes[$i] ?? '');
            $prod = trim($productos[$i] ?? '');
            $kil = (int) ($kilos[$i] ?? 0);

            if ($cli === '' || $prod === '' || $kil <= 0) {
                $error = 'Rellena cliente y producto en todas las líneas, con kilos mayores que 0.';
                break;
            }
        }

        if ($error === '') {
            $con = conectar();
            $totalKilos = 0;

            for ($i = 0; $i < $totalLineas; $i++) {
                $cli = trim($clientes[$i]);
                $prod = trim($productos[$i]);
                $kil = (int) $kilos[$i];

                if (!insertarPedido($con, $cli, $prod, $kil, $idEmp)) {
                    $error = 'Error al guardar uno de los pedidos.';
                    break;
                }
                $totalKilos += $kil;
            }

            mysqli_close($con);

            if ($error === '') {
                $_SESSION['resumen_lote'] = [
                    'pedidos' => $totalLineas,
                    'kilos'   => $totalKilos,
                    'usuario' => $usuario,
                ];
                header('Location: resumen_lote.php');
                exit;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Frutería - Registrar lote</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .bloque { border: 1px solid #bbb; padding: 12px; margin-bottom: 14px; max-width: 480px; }
        .bloque img { width: 64px; height: 64px; object-fit: contain; vertical-align: middle; margin-right: 10px; }
        label { display: inline-block; width: 85px; margin-top: 6px; }
        .error { color: #c62828; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Registrar lote de pedidos</h1>
    <p>Empleado: <?= htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8') ?> | Líneas: <?= $totalLineas ?></p>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <?php for ($i = 0; $i < $totalLineas; $i++): ?>
            <div class="bloque">
                <h2>
                    <img src="img/<?= htmlspecialchars($cajas[$i], ENT_QUOTES, 'UTF-8') ?>" alt="Caja <?= $i + 1 ?>">
                    PEDIDO <?= $i + 1 ?>
                </h2>
                <p>
                    <label for="cliente_<?= $i ?>">Cliente:</label>
                    <input type="text" name="cliente[<?= $i ?>]" id="cliente_<?= $i ?>" maxlength="30"
                           value="<?= htmlspecialchars(trim($clientes[$i] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </p>
                <p>
                    <label for="producto_<?= $i ?>">Producto:</label>
                    <input type="text" name="producto[<?= $i ?>]" id="producto_<?= $i ?>" maxlength="20"
                           value="<?= htmlspecialchars(trim($productos[$i] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </p>
                <p>
                    <label for="kilos_<?= $i ?>">Kilos:</label>
                    <input type="number" name="kilos[<?= $i ?>]" id="kilos_<?= $i ?>" min="1"
                           value="<?= htmlspecialchars(trim($kilos[$i] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </p>
            </div>
        <?php endfor; ?>

        <p>
            <button type="submit">GUARDAR LOTE</button>
            <a href="preparar.php">Volver a preparar</a>
        </p>
    </form>
</body>
</html>