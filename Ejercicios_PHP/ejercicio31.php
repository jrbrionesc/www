<?php

/*
Calcula la nota de un trimestre de la asignatura Programación. Un array almacenará las dos notas que ha sacado el 
alumno en los dos primeros controles. Si la media de los dos controles da un número mayor o igual a 5, el alumno está aprobado 
y se mostrará la media.
*/

$notas = [2,3];
$total = 0;

foreach ($notas as $not) {
    $total = $total +$not;
}

$media = round($total / COUNT($notas), 2);

if ($media >= 5) {
    echo "El alumno está aprobado con $media de nota media.";
}
else {
    echo "El alumno está suspendido con $media de nota media.";
}

?>