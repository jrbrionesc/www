<?php

/*
Programa que muestre los números del 1 al 100 sin mostrar los múltiplos de 5.
*/

for ($num=1; $num <=100; $num++) {
    $multiplo = $num%5;
    if ($multiplo != 0) {
        echo "$num ";
    }
}

?>