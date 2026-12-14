<?php
    session_start();
    require_once 'config.php';
    require_once 'bd.php';

    if(!isset($_SESSION['login'], $_SESSION['nombre'])){
        header('Location: entrada.php');
        exit;
    }

    $nombreUsuario = $_SESSION['nombre'];

    if(!isset($_SESSION['reto'])){
        $con = conectar();
        $reto = obtenerRetoAleatorio($con);
        mysqli_close($con);

        if(!$reto){
            die('No hay retos disponibles en la base de datos');
        }

        $reto['lista_imagenes'] = array_map('trim', explode(',', $reto['imagenes']));

        $_SESSION['reto'] = $reto;
        $_SESSION['pistas_visibles'] = 1;
        $_SESSION['intentos'] = 0;
    }
?>