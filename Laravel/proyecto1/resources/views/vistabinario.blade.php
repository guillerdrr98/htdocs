<?php
    try{
        if ($num === 0) {
            echo "0";
            return;
        } else {
            $actual = $num;
            $esNegativo = false;

            if ($actual < 0) {
                $esNegativo = true;
                $actual = $actual*(-1);
            }

            $binario = "";

            while ($actual > 0) {
                $residuo = $actual % 2;
                $binario = $residuo . $binario;
                $actual = intdiv($actual , 2);
            }

            if ($esNegativo) {
                $binario = "-" . $binario;
            }

            echo $binario;
        }
    }catch(Throwable $e){
        echo "El dato introducido debe ser un número";
    }
    
?>