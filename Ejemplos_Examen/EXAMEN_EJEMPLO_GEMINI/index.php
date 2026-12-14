<?php
// Ejercicio 1.a: comentario explicativo (RA1).
/**
 * Cuando el navegador solicita index.php a XAMPP, Apache recibe la petición HTTP y
 * delega el procesamiento al intérprete de PHP en el servidor. PHP ejecuta la lógica
 * y, si consulta la base de datos, se comunica con el servidor MySQL/MariaDB. Una vez
 * ejecutado el script en el servidor, se envía al navegador únicamente el HTML
 * resultante (nunca el código PHP), que el cliente renderiza.
 */

// Ejercicio 1.c: lógica de acceso (validación, consulta preparada, sesión y redirección).

session_start();
require_once 'config.php';
require_once 'bd.php';

$login = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $login = trim($_POST['login'] ?? '');
    $clave = trim($_POST['clave'] ?? '');

    if($login === '' || $clave === ''){
        $error = 'Usuario o clave incorrectos. Vuelva a intentarlo';
    }else{
        $con = conectar();
        $usuario = validarUsuario($con, $login, $clave);
        mysqli_close($con);

        if($usuario){
            $_SESSION['login'] = $usuario['login'];
            $_SESSION['nombre'] = $usuario['nombre'];
            header('Location: jugar.php');
            exit;
        }

        $error = 'Usuario o clave incorrectos. Vuelva a intentarlo';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Tragaperras – Acceso</h1>
    <form method="post" action="">
        <p>
            <label for="login">Login:</label>
            <input type="text" name="login" id="login" value="<?= htmlspecialchars($login, ENT_QUOTES, 'UTF-8')?>">
        </p>
        <p>
            <label for="clave">Clave:</label>
            <input type="password" name="clave" id="clave">
        </p>
        <p><label></label> <input type="submit" name="entrar" value="ENTRAR"></p>
    </form>
    <!-- Mensaje de error si el usuario o la clave no son correctos -->
    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>
</html>
