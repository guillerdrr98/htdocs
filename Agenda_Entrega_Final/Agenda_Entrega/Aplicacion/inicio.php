<?php
    require_once 'seguridad.php';
    require_once '../ConexionBD/funcionesBusqueda.php';

    $nombreUsuario = $_SESSION['nom_usuario'];
    $codUsuario = $_SESSION['cod_usuario'];

    $config = obtenerConfiguracion();
    $maxLote = $config['max_lote'];
    $numEmojis = $config['num_emojis'];
    $maxContactos = $config['max_contactos'];

    $contactosActuales = contarContactosUsuario($codUsuario);
    $huecosRestantes = max(0, $maxContactos - $contactosActuales);
    $topeLote = min($maxLote, $huecosRestantes);

    if ($topeLote <= 0) {
        $_SESSION['emojis_lote'] = [];
        header('Location: agenda.php');
        exit();
    }

    // Primera entrada: un único emoji aleatorio
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['emojis_lote'])) {
        $_SESSION['emojis_lote'] = ['emoji' . random_int(1, $numEmojis)];
    } elseif (isset($_POST['incrementar'])) {
        if (count($_SESSION['emojis_lote']) < $topeLote) {
            $_SESSION['emojis_lote'][] = 'emoji' . random_int(1, $numEmojis);
        }
        // Al llegar al tope se pasa directamente a agenda.php sin pulsar GRABAR
        if (count($_SESSION['emojis_lote']) >= $topeLote) {
            header('Location: agenda.php');
            exit();
        }
    } elseif (isset($_POST['grabar'])) {
        header('Location: agenda.php');
        exit();
    }

    $emojisActuales = $_SESSION['emojis_lote'];
    $cantidadContactos = count($emojisActuales);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contactos — Número de contactos</title>
</head>
<body>
    <main>
        <h1>Agenda de Contactos - Número de contactos</h1>
        <p>
            Usuario: <strong><?= $nombreUsuario ?></strong>
            &middot; Contactos a grabar: <strong><?= $cantidadContactos ?></strong>
            (Tope: <?= $topeLote ?>)
        </p>

        <div>
            <?php foreach ($emojisActuales as $emoji): ?>
                <img src="../imagenes/<?= $emoji ?>.png"
                     alt="<?= $emoji ?>"
                     width="48" height="48">
            <?php endforeach; ?>
        </div>

        <form method="post" action="inicio.php">
            <button type="submit" name="incrementar" value="1">INCREMENTAR</button>
            <button type="submit" name="grabar" value="1">GRABAR</button>
        </form>
    </main>
</body>
</html>