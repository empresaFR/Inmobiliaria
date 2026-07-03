
<?php

function calcularComision($valorPropiedad) {

    $comision = 0;

    // Escala de comisiones
    if ($valorPropiedad < 50000) {
        $comision = $valorPropiedad * 0.03; // 3%
    }
    elseif ($valorPropiedad >= 50000 && $valorPropiedad < 100000) {
        $comision = $valorPropiedad * 0.05; // 5%
    }
    elseif ($valorPropiedad >= 100000 && $valorPropiedad < 200000) {
        $comision = $valorPropiedad * 0.07; // 7%
    }
    else {
        $comision = $valorPropiedad * 0.10; // 10%
    }

    return $comision;
}