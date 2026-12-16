<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    $login = '';
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = trim($_POST['login'] ?? '');
        $clave = trim($_POST['clave'] ?? '');

        if ($login === '' || $clave === '') {
            $error = 'Credenciales incorrectas. Inténtalo de nuevo';
        } else {
            $con = conectar();
            $empleado = validarUsuario($con, $login, $clave);
            mysqli_close($con);

            if ($empleado) {
                $_SESSION['cod_tecnico'] = $empleado['cod_tecnico'];
                $_SESSION['login']   = $empleado['login'];
                header('Location: seleccion_equipos.php');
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
    <title>Soporte - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Soporte – Acceso</h1>
    <form method="post" action="">
        <p>
            <label for="login">Login:</label>
            <input type="text" name="login" id="login">
        </p>
        <p>
            <label for="clave">Clave:</label>
            <input type="password" name="clave" id="clave">
        </p>
        <p><input type="submit" name="entrar" value="ENTRAR"></p>
    </form>
    <!-- Mensaje de error si el usuario o la clave no son correctos -->
    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>
</html>