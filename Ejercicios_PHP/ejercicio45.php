<?php

/*
Escribe una página que calcule el sumatorio de un número entero introducido en una variable.
*/

$var = 23;
$sum = 0;

for ($num = 1; $num <= $var; $num++) {
    $sum = $sum + $num;
}

echo "El sumatorio de $var es $sum.";

?>