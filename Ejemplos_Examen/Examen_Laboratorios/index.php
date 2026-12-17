<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    $login = '';
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $login = trim($_POST['login'] ?? '');
        $clave = trim($_POST['clave'] ?? '');

        if($login === '' || $clave === ''){
            $error = 'Credenciales incorrectas. Inténtalo de nuevo';
        }else{
            $con = conectar();
            $usuario = validarUsuario($con, $login, $clave);
            mysqli_close($con);

            if($usuario){
                $_SESSION['id_prof'] = (int)$usuario['id_prof'];
                $_SESSION['login'] = $usuario['login'];
                $_SESSION['departamento'] = $usuario['departamento'];
                header('Location: mapa_aula.php');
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
    <title>Laboratorios - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Laboratorios – Acceso</h1>
    <form method="post" action="">
        <p>
            <label for="login">Login:</label>
            <input type="text" name="login" id="login">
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