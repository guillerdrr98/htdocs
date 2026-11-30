<?php
    function tirada(): array{
        $tirada = [];

        $cartasDisponibles = ["cereza.png", "limon.png", "sandia.png", "uva.png"];

        for($i=0; $i<3; $i++){
            $carta_aleatoria = $cartasDisponibles[rand(0, count($cartasDisponibles) - 1)];
            $tirada[] = $carta_aleatoria;
        }

        return $tirada;
    }
?>