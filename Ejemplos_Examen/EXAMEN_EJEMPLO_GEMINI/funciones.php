<?php
    function calcularPremio(array $tirada, array $premios): int {
        $conteo = array_count_values($tirada);
        $maxRepeticiones = max($conteo);

        if ($maxRepeticiones === 3) {
            $frutaGanadora = array_search(3, $conteo, true);
            return $premios[$frutaGanadora] ?? 0;
        }

        if ($maxRepeticiones === 2) {
            return PREMIO_PAREJA;
        }

        return 0;
    }
?>