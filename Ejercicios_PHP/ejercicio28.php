<?php

/*
Escribe una página que calcule el salario semanal de un trabajador teniendo en cuenta que las horas ordinarias 
(40 primeras horas de trabajo) se pagan a 12 euros la hora. A partir de la hora 41, se pagan a 16 euros la hora.
*/

$horas_trab = 63;
$salario = 0;

if ($horas_trab <= 0) {
    echo "Las horas no son correctas.";
}
elseif ($horas_trab >= 0 AND $horas_trab < 41) {
    $salario = $horas_trab * 12;
    echo "El salario semanal es de $salario €.";
}
else {
    $salario = (40 * 12) + ($horas_trab - 40) * 16;
    echo "El salario semanal es de $salario €.";
}

?>