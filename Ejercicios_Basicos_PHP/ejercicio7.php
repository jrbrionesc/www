<?php
/*
Implementa un programa PHP que disponga de un conjunto de 10 valores numéricos almacenados en un array indexado. 
Una vez tengas este conjunto, y utilizando el bucle foreach, calcula la suma de todos los elementos y muestra la media 
dentro de un elemento HTML título h1 con el texto en color rojo. Ejemplo: ($array=[12, 20, 4, 50, 21, 99, 84, 9, 54, 77]) 
La media de los números es 43
*/

$array=[124, 2, 4, 50, 31, 99, 34, 9, 54, 77];
$total=0;

foreach ($array as $num) {
        $total = $total +$num;
}

$media = round($total / count($array), 2);
echo "<h1 style='color: red'>La media de los números es $media</h1>";

?>