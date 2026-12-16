<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    $usuarioInput = '';
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $usuarioInput = trim($_POST['usuario'] ?? '');
        $clave = trim($_POST['clave'] ?? '');

        if ($usuarioInput === '' || $clave === '') {
            $error = 'Credenciales incorrectas. Inténtalo de nuevo';
        } else {
            $con = conectar();
            $empleado = validarUsuario($con, $usuarioInput, $clave);
            mysqli_close($con);

            if ($empleado) {
                $_SESSION['id_emp']  = $empleado['id_emp'];
                $_SESSION['usuario'] = $empleado['usuario'];
                $_SESSION['turno']   = $empleado['turno'];
                header('Location: preparar.php');
                exit;
            }

            $error = 'Credenciales incorrectas. Inténtalo de nuevo';
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Frutería - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Frutería – Acceso</h1>
    <form method="post" action="">
        <p>
            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario" value="<?= htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8')?>">
        </p>
        <p>
            <label for="clave">Clave:</label>
            <input type="password" name="clave" id="clave">
        </p>
        <p>
            <input type="submit" name="entrar" value="ENTRAR">
        </p>
    </form>
    <!-- Mensaje de error si el usuario o la clave no son correctos -->
    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>
</html>