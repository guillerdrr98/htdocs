<?php
    session_start();

    require_once 'config.php';

    if (!isset($_SESSION['login'], $_SESSION['nombre'])) {
        $_SESSION['login'] = 'ana';
        $_SESSION['nombre'] = 'Ana García';
    }

    $nombre = $_SESSION['nombre'];
    $maxRondas = NUM_RONDAS;
    $error = '';

    if(!isset($_SESSION['puntos_victoria'])){
        $_SESSION['puntos_victoria'] = (int)PUNTOS_VICTORIA;
    }

    if(!isset($_SESSION['puntos_empate'])){
        $_SESSION['puntos_empate'] = (int)PUNTOS_EMPATE;
    }

    if(!isset($_SESSION['puntos_perdida'])){
        $_SESSION['puntos_perdida'] = 0;
    }

    if (!isset($_SESSION['ronda'])) {
        $_SESSION['ronda'] = 1;
    }

    $jugadas = [
        'piedra' => 'piedra.png',
        'papel' => 'papel.png',
        'tijera' => 'tijera.png',
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST)) {   
        $rondaActual = (int) $_SESSION['ronda'];
        $puntosVictoria = (int) $_SESSION['puntos_victoria'];
        $puntosEmpate = (int) $_SESSION['puntos_empate'];
        $puntosPerdida = (int) $_SESSION['puntos_perdida'];

        if(!isset($_POST['jugada'])){
            $error = 'Debes elegir una jugada';
        } else {
            
            $opciones = array_keys($jugadas);
            $opcionJugador = $_POST['jugada'];
            $maxIndice = count($opciones) - 1;
            $numeroAleatorio = random_int(0,$maxIndice); 
            $opcionMaquina = $opciones[$numeroAleatorio];
            //$resultado = resultadoRonda($opcionJugador, $opcionMaquina);
            $rondaActual+=1;

            $_SESSION['ronda'] = $rondaActual;

            
        }
    }
$rondaVista = (int) $_SESSION['ronda'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Piedra, papel o tijera - Partida</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .ronda { color: #1565c0; font-weight: bold; }
        .opcion { display: inline-block; text-align: center; margin-right: 40px; }
        .opcion img, .jugada img { width: 100px; height: 100px; }
        .jugada { display: inline-block; text-align: center; margin-right: 20px; }
        .gana { color: #2e7d32; } .pierde { color: #c62828; } .empate { color: #ef6c00; }
    </style>
</head>
<body>
    <h1>Bienvenido/a, <?=htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');?></h1>
    <p class="ronda">Ronda <?= min($rondaVista,$maxRondas) ?> de <?= $maxRondas ?></p>

    <form method="post" action="jugar.php">
        <p>Elige tu jugada:</p>
        <?php foreach ($jugadas as $opcion => $valor):?>
            <div class="opcion">
                <img src="img/<?= htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'); ?>"
                    alt = "<?= htmlspecialchars($opcion, ENT_QUOTES, 'UTF-8');?>">
                <input type="radio" name="jugada" value="<?=htmlspecialchars($opcion, ENT_QUOTES, 'UTF-8');?>"> <?=htmlspecialchars($opcion, ENT_QUOTES, 'UTF-8');?>
            </div>
        <?php endforeach; ?>
        <?php if ($error !== ''): ?>
            <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <!-- Campos ocultos con el estado de la partida -->
        <?php if($_SESSION['ronda'] <= $maxRondas):?>
            <p><input type="submit" name="jugar" value="JUGAR"></p>
        <?php endif;?>
    </form>
    <?php if($_SESSION['ronda'] > $maxRondas):?>
        <form method="post" action="guardar.php">
            <p><input type="submit" name="jugar" value="GUARDAR RESULTADO"></p>
        </form>
    <?php endif;?>

    <?php if(isset($_POST['jugar'])):?>
        <hr>
        <h3>Última ronda:</h3>
        <div class="jugada">Tú<br><img src="img/<?=$opcionJugador?>.png" alt="<?=$opcionJugador?>"></div>
        <div class="jugada"><strong>vs</strong></div>
        <div class="jugada">Máquina<br><img src="img/<?=$opcionMaquina?>.png" alt="<?=$opcionMaquina?>"></div>
        <h2 class="gana">¡GANAS la ronda!</h2>

        <p><strong>Marcador:</strong> Ganadas 2 · Empatadas 1 · Perdidas 0</p>
    <?php endif;?>
</body>
</html>