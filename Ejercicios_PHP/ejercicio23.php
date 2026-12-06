<?php

/*
Crear un array con 10 números y mostrar al final si se ha introducido alguno negativo.
*/

$array = [3, 76, 32, 98, 5, 7, 1, 6, 44, 3];

$negativo = 0;

foreach ($array as $num) {
    if ($num < 0) {
        $negativo++;
    }
}

if ($negativo > 0) {
    echo "Hay números negativos.";
} else {
    echo "No hay números negativos.";
}

?>