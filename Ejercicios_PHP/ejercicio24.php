<?php

/*
Crear un array con las notas de alumnos y decir al final si hay algún suspenso.
*/

$array = [5.5, 6.7, 3.25, 9.9, 10, 7.25];
$susp = false;

foreach ($array as $num) {
    if ($num < 5) {
        $susp = true;
    }
}

if ($susp == true) {
    echo "Hay alumnos suspendidos.";
}
else {
    echo "No hay alumnos suspendidos.";
}

?>