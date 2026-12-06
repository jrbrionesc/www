<?php

/*
Leer un array de números y mostrar si es par o impar hasta que encuentre un 0 o número negativo.
*/

$array = [ 34, 12, 8, 4, 3, 2, 9, 11, 0];

foreach ($array as $num) {
    if ($num <= 0) {
        break;
    }
    elseif ($num%2==0) {
        echo "El número $num es par<br>";
    }
    else {
        echo "El número $num es impar<br>";
    }
}

?>