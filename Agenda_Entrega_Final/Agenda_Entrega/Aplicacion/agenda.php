<?php
    require_once 'seguridad.php';
    require_once '../ConexionBD/funcionesBusqueda.php';
    require_once 'funciones.php';

    $config = obtenerConfiguracion();
    $maxLote = $config['max_lote'];
    $numEmojis = $config['num_emojis'];
    $maxContactos = $config['max_contactos'];

    $codUsuario = $_SESSION['cod_usuario'];
    $huecosRestantes = max(0, $maxContactos - contarContactosUsuario($codUsuario));
    $topePermitido = min($maxLote, $huecosRestantes);

    $emojisLote = $_SESSION['emojis_lote'];
    if (!is_array($emojisLote) || $emojisLote === []) {
        $emojisLote = ['emoji' . random_int(1, $numEmojis)];
    }

    $cantidad = min(count($emojisLote), max(1, $topePermitido));
    $emojisLote = array_slice($emojisLote, 0, $cantidad);
    $emojisDisponibles = obtenerEmojis($numEmojis);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Contactos - Lote de Contactos</title>
</head>
<body>
    <h1>Agenda de Contactos - Lote de Contactos</h1>
    <p>
        Usuario: <strong><?= $_SESSION['nom_usuario'] ?></strong> |
        <a href="inicio.php">Volver a inicio</a> |
        <a href="salir.php">Cerrar sesión</a>
    </p>

    <form action="grabado.php" method="POST">
        <?php for ($i = 0; $i < $cantidad; $i++): ?>
            <?php
            $valorEmoji = $emojisLote[$i];
            $indiceEmoji = array_search($valorEmoji . '.png', $emojisDisponibles, true);
            if ($indiceEmoji === false) {
                $indiceEmoji = $i % max(1, count($emojisDisponibles));
            }
            ?>
            <fieldset>
                <legend>Contacto <?= $i + 1 ?></legend>

                <span>Emoji asignado:</span>
                <?= pintarEmojis($emojisDisponibles, $indiceEmoji) ?>
                <input type="hidden" name="contactos[<?= $i ?>][emoji]" value="<?= $valorEmoji ?>"><br><br>

                <label for="nombre_<?= $i ?>">Nombre:</label>
                <input type="text" id="nombre_<?= $i ?>" name="contactos[<?= $i ?>][nombre]" maxlength="30" required><br><br>

                <label for="apellidos_<?= $i ?>">Apellidos:</label>
                <input type="text" id="apellidos_<?= $i ?>" name="contactos[<?= $i ?>][apellidos]" maxlength="50" required><br><br>

                <label for="telefono_<?= $i ?>">Teléfono (9 dígitos):</label>
                <input type="text" id="telefono_<?= $i ?>" name="contactos[<?= $i ?>][telefono]" pattern="\d{9}" maxlength="9" required><br><br>

                <label for="email_<?= $i ?>">Email:</label>
                <input type="email" id="email_<?= $i ?>" name="contactos[<?= $i ?>][email]" maxlength="80" required>
            </fieldset>
            <br>
        <?php endfor; ?>

        <button type="submit">Grabar</button>
    </form>
</body>
</html>