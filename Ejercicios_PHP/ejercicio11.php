<?php

/*
Leer un array de números y mostrar la media de todos los números introducidos hasta que se encuentre un número negativo.
*/

$array = [9, 3, 5, 45, 6, 7, 8, 9, 3, 2, -4, 7, 1, 3];

$suma = 0;
$contador = 0;

foreach ($array as $num) {
    if ($num < 0) {
        break;
    }
$suma = $suma + $num;
$contador++;
}
$media = $suma / $contador;
echo "La media de los números introducidos antes del negativo es $media.";

?>