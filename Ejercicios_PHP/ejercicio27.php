<?php

/*
Escribe una página en la que, dado un número del 1 al 7, escriba el correspondiente nombre del día de la semana.
*/

$dia = 2;

if ($dia == 1) {
    echo "Lunes.";
}
elseif ($dia == 2) {
    echo "Martes.";
}
elseif ($dia == 3) {
    echo "Miércoles.";
}
elseif ($dia == 4) {
    echo "Jueves.";
}
elseif ($dia == 5) {
    echo "Viernes.";
}
elseif ($dia == 6) {
    echo "Sábado.";
}
elseif ($dia == 7) {
    echo "Domingo.";
}
else {
    echo "El número no es correcto";
}

?>