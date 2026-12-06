<?php

/*
Asignar a una variable n un valor numérico y calcular su factorial.
*/

$n = 6;
$factorial = 1;

for ($num = 1; $num <= $n; $num++) {
$factorial = $factorial * $num;     
}

echo "El factorial de $n es $factorial.";

?>