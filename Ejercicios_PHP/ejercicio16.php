<?php

/*
Crear un array de 10 números y mostrar la media de los números positivos, la media de los números negativos y la 
cantidad de ceros.
*/

$array = [3, 0, -9, 1, 2, -3, 0, -6, 8, -4];
$suma_pos = 0;
$contador_pos = 0;
$suma_neg = 0;
$contador_neg = 0;
$cont_ceros = 0;

foreach ($array as $num) {
    if ($num > 0) {
        $suma_pos = $suma_pos + $num;
        $contador_pos++;
    }
    elseif ($num < 0)  {
        $suma_neg = $suma_neg + $num;
        $contador_neg++;
    }
    else {
        $cont_ceros++;
    }
}

$media_pos = $suma_pos / $contador_pos;
$media_neg = $suma_neg / $contador_neg;

    echo "La media de los números positivos es $media_pos<br>";
    echo "La media de los números negativos es $media_neg<br>";
    echo "La cantida de los 0 es $cont_ceros<br>";

?>