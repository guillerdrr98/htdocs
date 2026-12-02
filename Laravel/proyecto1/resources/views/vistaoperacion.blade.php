<?php
    $resultado = 0;
    switch($operador){
        case 'suma':
            $resultado = $num1 + $num2;
            break;
        case 'resta':
            $resultado = $num1 - $num2;
            break;
        case 'multiplicacion':
            $resultado = $num1 * $num2;
            break;
        case 'division':
            $resultado = $num1 / $num2;
            break;
    }
    echo $resultado;
?>