<?php

/*
Leer un array de números y mostrar la suma de todos los números introducidos hasta que se encuentre un número negativo.
*/

$array = [23, 54, 21, 65, 3, 5, 8, 9, 10, 0, 83, -4, 59, 25];
$suma = 0;

foreach ($array as $num) {
    if ($num < 0) {
        break;
    }
$suma = $suma + $num;    
}
echo "La suma de los números hasta el negativo es $suma.";
?>