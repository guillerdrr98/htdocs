<?php
    require_once 'seguridad.php';
    require_once '../ConexionBD/funcionesBusqueda.php';

    $msgError = "";
    $msgExito = "";

    $config = obtenerConfiguracion();
    $maxLote = $config['max_lote'];
    $numEmojis = $config['num_emojis'];
    $maxContactos = $config['max_contactos'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nuevoLote = $_POST['max_lote'];
        $nuevosEmojis = $_POST['num_emojis'];
        $nuevoTope = $_POST['max_contactos'];

        if (actualizarConfiguracion($nuevoLote, $nuevosEmojis, $nuevoTope)) {
            $maxLote = $nuevoLote;
            $numEmojis = $nuevosEmojis;
            $maxContactos = $nuevoTope;
            $msgExito = "Configuración guardada.";
        } else {
            $msgError = "No se pudo guardar la configuración.";
        }
    }

$usuarios = listarUsuariosConContactos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Contactos - Panel de Administración</title>
</head>
<body>
    <h1>Agenda de Contactos - Panel de Administración</h1>
    <p>
        Conectado como: <?= $_SESSION['nom_usuario'] ?> (rol <?= $_SESSION['rol'] ?>) |
        <a href="salir.php">Cerrar sesión</a>
    </p>

    <?php if ($msgError !== ""): ?>
        <p style="color: red;"><?= $msgError ?></p>
    <?php endif; ?>

    <?php if ($msgExito !== ""): ?>
        <p style="color: green;"><?= $msgExito ?></p>
    <?php endif; ?>

    <form action="admin.php" method="POST">
        <label for="max_lote">Contactos por lote (3-8):</label>
        <input type="number" id="max_lote" name="max_lote" value="<?= $maxLote ?>" min="3" max="8" required><br><br>

        <label for="num_emojis">Emojis disponibles (4-10):</label>
        <input type="number" id="num_emojis" name="num_emojis" value="<?= $numEmojis ?>" min="4" max="10" required><br><br>

        <label for="max_contactos">Máx. contactos por usuario (10-100):</label>
        <input type="number" id="max_contactos" name="max_contactos" value="<?= $maxContactos ?>" min="10" max="100" required><br><br>

        <button type="submit">Guardar configuración</button>
    </form>

    <h2>Usuarios registrados</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Cód.</th>
                <th>Nombre</th>
                <th>Rol</th>
                <th>Contactos</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($usuarios)): ?>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['codigo'] ?></td>
                        <td><?= $u['nombre'] ?></td>
                        <td><?= $u['rol'] ?></td>
                        <td><?= $u['total_contactos'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No hay usuarios registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>