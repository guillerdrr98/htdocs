<?php
// Ejercicio 1.a: comentario explicativo (RA1).

// Ejercicio 1.c: lógica de acceso (validación, consulta preparada, sesión y redirección).
session_start();
require_once 'bd.php';
$error="";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $login = $_POST["login"];
    $clave = $_POST["clave"];

    if (validarUsuario($login, $clave)) {
        // Usuario autenticado, establecer la sesión y redirigir a la página principal
        $_SESSION["login"] = $login;
        //Buscamos y guardamos el nombre del usuario en una variable de sesión
        $conn = conectar();
        $stmt = $conn->prepare("SELECT nombre FROM jugadores WHERE login = ?");
        $stmt->bind_param("s", $_SESSION['login']);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $_SESSION['nombre'] = $fila['nombre'];
        $conn->close();
        header("Location: jugar.php");
        exit();
    } else {
        // Usuario no autenticado, mostrar mensaje de error
        $error = "Credenciales incorrectas. Inténtalo de nuevo.";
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
        <p><label for="login">Login:</label> <input type="text" name="login" id="login" required></p>
        <p><label for="clave">Clave:</label> <input type="password" name="clave" id="clave" required></p>
        <p><label></label> <input type="submit" name="entrar" value="ENTRAR"></p>
    </form>
    <!-- Mensaje de error si el usuario o la clave no son correctos -->
    <p class="error"><?=$error?></p>
</body>
</html>
