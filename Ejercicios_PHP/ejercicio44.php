<?php

/*
Escribe una página que muestre, cuente y sume los múltiplos de 3 que hay entre 1 y un número introducido en una 
variable.
*/

$var = 14;
$cont = 0;
$sum = 0;

for ($num = 1; $num <= $var; $num++) {
    if ($num % 3 == 0) {
        echo "$num <br>";
        $sum = $sum + $num;
        $cont++;
    }

}
echo "Entre 1 y $var hay $cont múltiplos de 3.<br>";
echo "La suma de los múltiplos de 3 entre 1 y $var es $sum.<br>";
?>