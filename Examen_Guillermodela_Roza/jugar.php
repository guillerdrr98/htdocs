<?php
    session_start();
    require_once('config.php');
    require_once('funciones.php');

    $premios = array(
        array("cereza" => 2,
            "limon" => 4,
            "uva" => 6,
        "sandia" => 10));

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $tirar = $_POST['tirar'];
        if(isset($tirar)){
            $_SESSION['tiradas']++;
            $_SESSION['creditos']--;

            $tirada = tirada();
            //calcularPremio($tirada, $premios);
        }
    }

    $tiradas = isset($_SESSION['tiradas']) ? $_SESSION['tiradas'] : 0;
    $creditos = isset($_SESSION['creditos']) ? $_SESSION['creditos'] : CREDITOS_INICIALES;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Partida</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .contenedor { display: flex; gap: 60px; align-items: flex-start; }
        .creditos { color: #1565c0; font-size: 20px; font-weight: bold; margin: 0; }
        .maquina { background: #263238; border-radius: 14px; padding: 16px; display: inline-flex; gap: 18px; }
        .rodillo { background: #fff; border-radius: 8px; width: 140px; height: 136px;
                   display: flex; align-items: center; justify-content: center; }
        .rodillo img { width: 110px; height: 110px; }
        .premios { border-collapse: collapse; }
        .premios td { border: 1px solid #888; padding: 4px 12px; }
        .premios img { width: 32px; height: 32px; }
        .gana { color: #2e7d32; } .pareja { color: #ef6c00; } .nada { color: #c62828; }
        form { display: inline; }
    </style>
</head>
<body>
    <div class="contenedor">
        <div>
            <h1>Bienvenido/a, <?=$_SESSION['nombre']?></h1>

            <?php
                if(isset($tirada)){
                    echo '<div class="maquina">';
                    for($i=0; $i<NUM_RODILLOS; $i++){
                        echo '<div class="rodillo"><img src="img/'.$tirada[$i].'" alt="uva"></div>';
                    }
                    echo "</div>";
                }
            ?>
            <h2 class="gana">¡TRES IGUALES! Ganas 6 créditos</h2>

            <form method="post" action="jugar.php">
                <input type="submit" name="tirar" value="TIRAR">
            </form>
            <form method="post" action="guardar.php">
                <input type="submit" name="cobrar" value="COBRAR">
            </form>
        </div>
            
        <div>
            <p class="creditos">Créditos: <?=$creditos?></p>
            <p>Tiradas: <?=$tiradas?></p>
            <h3>Tabla de premios</h3>
            <table class="premios">
                <tr><td><img src="img/cereza.png" alt="cereza"> × 3</td><td>2</td></tr>
                <tr><td><img src="img/limon.png" alt="limon"> × 3</td><td>4</td></tr>
                <tr><td><img src="img/uva.png" alt="uva"> × 3</td><td>6</td></tr>
                <tr><td><img src="img/sandia.png" alt="sandia"> × 3</td><td>10</td></tr>
                <tr><td>Dos iguales</td><td>1</td></tr>
            </table>
        </div>
    </div>
</body>
</html>
