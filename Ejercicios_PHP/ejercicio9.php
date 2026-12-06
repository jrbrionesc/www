<?php

/*
Leer un array de números y mostrar cuántos números se han introducido hasta que encuentre un número negativo.
*/

$array = [32, 4, 7, 9, 7, 3, 2, -3, 1, -4, 5, 23, -2];

$contador = 0;

foreach ($array as $num) {
    if ($num < 0) {
        break;
    }
$contador++;
}

echo "Se han introducido $contador números hasta llegar a un negativo";

?>