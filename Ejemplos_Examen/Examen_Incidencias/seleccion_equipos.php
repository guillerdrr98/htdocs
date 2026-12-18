<?php
    session_start();
    require_once 'config.php';

    if (!isset($_SESSION['cod_tecnico'], $_SESSION['login'])) {
        header('Location: login.php');
        exit;
    }

    $equipos = [
        'pc.png',
        'monitor.png',
        'impresora.png',
        'router.png',
        'proyector.png',
    ];

    $maxEquipos = 4;

    // Inicializar el array de equipos en sesión con 1 equipo aleatorio si aún no existe
    if (!isset($_SESSION['equipos']) || !is_array($_SESSION['equipos']) || count($_SESSION['equipos']) === 0) {
        $_SESSION['equipos'] = [$equipos[array_rand($equipos)]];
    }

    // Procesar acciones POST: NUEVA AVERÍA o ELIMINAR ÚLTIMO
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
        if ($_POST['accion'] === 'anadir' && count($_SESSION['equipos']) < $maxEquipos) {
            $_SESSION['equipos'][] = $equipos[array_rand($equipos)];
        } elseif ($_POST['accion'] === 'eliminar' && count($_SESSION['equipos']) > 1) {
            array_pop($_SESSION['equipos']);
        }
    }

    $totalEquipos = count($_SESSION['equipos']);

    // Si se alcanzan los 4 equipos, redirigir automáticamente a parte_averia.php
    if ($totalEquipos >= $maxEquipos) {
        header('Location: parte_averia.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Soporte - Seleccionar equipos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .equipos { display: flex; gap: 12px; margin: 20px 0; flex-wrap: wrap; }
        .equipos img { width: 110px; height: 110px; object-fit: contain; border: 1px solid #ccc; padding: 6px; }
        .acciones { display: flex; gap: 12px; align-items: center; margin-top: 15px; flex-wrap: wrap; }
        .btn-continuar { display: inline-block; padding: 6px 14px; background: #2e7d32; color: #fff; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Seleccionar equipos averiados</h1>
    <p>Hola <?= htmlspecialchars($_SESSION['login'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Equipos a revisar: <?= (int) $totalEquipos ?> de <?= (int) $maxEquipos ?></p>

    <div class="equipos">
        <?php foreach ($_SESSION['equipos'] as $equipo): ?>
            <img src="img/<?= htmlspecialchars($equipo, ENT_QUOTES, 'UTF-8') ?>" alt="Equipo averiado">
        <?php endforeach; ?>
    </div>

    <form method="post" action="">
        <div class="acciones">
            <button type="submit" name="accion" value="anadir">NUEVA AVERÍA</button>
            <?php if ($totalEquipos > 1): ?>
                <button type="submit" name="accion" value="eliminar">ELIMINAR ÚLTIMO</button>
            <?php endif; ?>
            <?php if ($totalEquipos >= 1 && $totalEquipos < $maxEquipos): ?>
                <a class="btn-continuar" href="parte_averia.php">RELLENAR PARTE</a>
            <?php endif; ?>
        </div>
    </form>
</body>
</html>