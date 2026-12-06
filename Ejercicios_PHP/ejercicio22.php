<?php

/*
Crear un array de sueldos y mostrar el sueldo máximo.
*/

$sueldos = [1200.85, 2500.78, 2535.25, 3365.45, 1890.90, 1723.56];

$max_sueldo = $sueldos[0];

foreach ($sueldos as $suel) {
    if ($suel > $max_sueldo) {
        $max_sueldo = $suel;
    }
}

echo "El sueldo máximo es $max_sueldo<br>";

?>