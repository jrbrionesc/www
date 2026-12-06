<?php

/*
Leer un array de números y mostrar si es positivo o negativo hasta que se encuentre un 0.
*/

$array = [2, 4, 83, -3, 4, -9, 5, 6, 0, -11, 54, 32];

foreach ($array as $num) {
    if ($num < 0) {
    echo "El numero $num es negativo<br>";
    }
    elseif ($num > 0) {
    echo "El numero $num es positivo<br>";
    }
    else {
    break;
    }
}

?>