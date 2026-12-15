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

    $mensaje = '';
    $imagenes = $_SESSION['reto']['lista_imagenes'];
    $totalImagenes = count($imagenes);

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $accion = $_POST['accion'] ?? '';

        if($accion === 'pista') {
            if($_SESSION['pistas_visibles'] < $totalImagenes){
                $_SESSION['pistas_visibles']++;
            } else {
                $mensaje = 'Ya se muestran todas las imágenes disponibles.';
            }
        } elseif ($accion === 'responder'){
            $respuesta = strtoupper(trim($_POST['respuesta'] ?? ''));
            $solucion = strtoupper(trim($_SESSION['reto']['solucion']));
            $_SESSION['intentos']++;

            if($respuesta === ''){
                $mensaje = 'Escribe una respuesta antes de comprobar.';
            } elseif ($respuesta === $solucion){
                $_SESSION['resultado_partida'] = [
                    'acierto'        => true,
                    'intentos'       => $_SESSION['intentos'],
                    'pistas_usadas'  => $_SESSION['pistas_visibles'],
                    'solucion'       => $_SESSION['reto']['solucion'],
                ];
                header('Location: resultado.php');
                exit;
            } else {
                $mensaje = 'Respuesta incorrecta. Inténtalo de nuevo o pide otra pista.';
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Jeroglífico</title>
</head>
<body>
    <h1>Jeroglífico</h1>
    <p>Bienvenid@, <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></p>
    <p>Pista: <?= htmlspecialchars($_SESSION['reto']['enunciado'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Intentos realizados: <?= (int) $_SESSION['intentos'] ?> | Imágenes visibles: <?= (int) $_SESSION['pistas_visibles'] ?> / <?= (int) $totalImagenes ?></p>

    <div>
        <?php for ($i = 0; $i < $_SESSION['pistas_visibles']; $i++): ?>
            <img src="img/<?= htmlspecialchars($imagenes[$i], ENT_QUOTES, 'UTF-8') ?>" alt="Pista <?= $i + 1 ?>" width="140" height="140">
        <?php endfor; ?>
    </div>

    <?php if ($mensaje !== ''): ?>
        <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <?php if ($_SESSION['pistas_visibles'] < $totalImagenes): ?>
            <button type="submit" name="accion" value="pista">Mostrar siguiente imagen</button>
        <?php endif; ?>

        <p>
            <label for="respuesta">Tu respuesta:</label>
            <input type="text" name="respuesta" id="respuesta">
            <button type="submit" name="accion" value="responder">Comprobar</button>
        </p>
    </form>
</body>
</html>