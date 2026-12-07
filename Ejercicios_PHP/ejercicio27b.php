<?php

/*
Escribe una página en la que, dado un número del 1 al 7, escriba el correspondiente nombre del día de la semana.
*/

$dia = 8;

switch ($dia) {
    case 1:
        echo "Lunes.";
        break;
    case 2:
        echo "Martes.";
        break;
    case 3:
        echo "Miércoles.";
        break;
    case 4:
        echo "Jueves.";
        break;
    case 5:
        echo "Viernes.";
        break;
    case 6:
        echo "Sábado.";
        break;
    case 7:
        echo "Domingo.";
        break;
    default:
        echo "Error, el número no es correcto, debe de estar entre 1 y 7.";
}

?>