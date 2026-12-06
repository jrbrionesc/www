<?php

/*
Leer un array de números y mostrar su cuadrado hasta que se encuentre un número negativo.
*/

$array = [5, 7, 2, 4, 7, -8, 3, 9];

foreach ($array as $num) {   
    if ($num < 0) {
        break;
    }
$cuadrado = $num * $num;
echo "$num, $cuadrado<br>";
    
}

?>