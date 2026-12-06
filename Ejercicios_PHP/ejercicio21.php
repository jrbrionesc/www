<?php

/*
Dado un array de 6 notas, escribir la cantidad de alumnos aprobados y suspensos.
*/

$notas = [0, 1, 9.5, 3.9, 5, 9];

$apro = 0;
$susp = 0;

foreach ($notas as $not) {
    if ($not >= 5) {
        $apro++;
    }
    else {
        $susp++;
}
}
echo "Han aprobado $apro alumnos<br>";
echo "Han suspendido $susp alumnos<br>";

?>