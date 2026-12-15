<?php

/*
Escribe un programa que muestre en una tabla de tres columnas el cuadrado y el cubo de los 5 primeros números 
enteros a partir de uno que se introduce en una variable.
*/

$num = 6;

echo "<table border=1>";

for ($n = $num; $n < $num + 5; $n++) {
    echo "<tr> <td>$n</td>";
    $cuadrado = $n * $n;
    $cubo = $n * $n * $n;
    echo "<td>$cuadrado</td>";
    echo "<td>$cubo</td></tr>";
}
echo "</table>";
?>