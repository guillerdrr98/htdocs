<?php
    session_start();
    require_once 'config.php';

    if(!isset($_SESSION['id_emp'], $_SESSION['usuario'], $_SESSION['turno'])){
        header('Location: index.php');
        exit;
    }

    $frutas = [
        'caja_manzana.png',
        'caja_pera.png',
        'caja_naranja.png',
        'caja_platano.png',
        'caja_fresa.png',
        'caja_kiwi.png',
    ];

    $maxCajas = 6;

    // Inicializar el array de cajas en sesión con 1 caja aleatoria si aún no existe
    if(!isset($_SESSION['cajas']) || !is_array($_SESSION['cajas']) || count($_SESSION['cajas']) === 0){
        $_SESSION['cajas'] = [$frutas[array_rand($frutas)]];
    }

    // Procesar pulsación de AÑADIR CAJA
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'anadir') {
        if (count($_SESSION['cajas']) < $maxCajas) {
            $_SESSION['cajas'][] = $frutas[array_rand($frutas)];
        }
    }

    // Si se alcanzan las 6 cajas, redirigir automáticamente a registrar_lote.php
    if (count($_SESSION['cajas']) >= $maxCajas) {
        header('Location: registrar_lote.php');
        exit;
    }

    $totalCajas = count($_SESSION['cajas']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Frutería - Preparar lote</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .cajas { display: flex; gap: 12px; margin: 20px 0; flex-wrap: wrap; }
        .cajas img { width: 110px; height: 110px; object-fit: contain; border: 1px solid #ccc; padding: 6px; }
        .acciones { display: flex; gap: 12px; align-items: center; margin-top: 15px; }
        .btn-continuar { display: inline-block; padding: 6px 14px; background: #2e7d32; color: #fff; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Preparar lote de pedidos</h1>
    <p>Hola <?= htmlspecialchars($_SESSION['usuario'], ENT_QUOTES, 'UTF-8') ?> (Turno: <?= htmlspecialchars($_SESSION['turno'], ENT_QUOTES, 'UTF-8') ?>)</p>
    <p>Cajas seleccionadas: <?= (int) $totalCajas ?> de <?= (int) $maxCajas ?></p>

    <div class="cajas">
        <?php foreach ($_SESSION['cajas'] as $caja): ?>
            <img src="img/<?= htmlspecialchars($caja, ENT_QUOTES, 'UTF-8') ?>" alt="Caja de fruta">
        <?php endforeach; ?>
    </div>

    <form method="post" action="">
        <div class="acciones">
            <button type="submit" name="accion" value="anadir">AÑADIR CAJA</button>
            <?php if ($totalCajas >= 1 && $totalCajas < $maxCajas): ?>
                <a class="btn-continuar" href="registrar_lote.php">CONTINUAR</a>
            <?php endif; ?>
        </div>
    </form>
</body>
</html>