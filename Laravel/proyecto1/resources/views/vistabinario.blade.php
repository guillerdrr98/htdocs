<?php
    // Asegúrate de que $num sea entero antes de operar
    $num = (int) $num;

    if ($num === 0) {
        echo "0";
        return;
    } else {
        $actual = $num;
        $esNegativo = false;

        if ($actual < 0) {
            $esNegativo = true;
            $actual = -$actual;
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
?>