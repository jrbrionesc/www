<?php

/*
Realiza una página que almacene en una variable una hora y que muestre buenos días, buenas tardes o buenas noches 
según la hora. Se utilizarán los tramos de 6 a 12, de 13 a 20 y de 21 a 5, respectivamente. Solo se tienen en cuenta las horas.
*/

$hora = 23;


if ($hora < 0 or $hora >= 24) {
    echo "La hora introducida no es correcta.";
}
elseif ($hora >= 6 and $hora <= 12) {
    echo "Buenos días.";
} 
elseif ($hora > 12 and $hora <= 20) {
    echo "Buenas tardes.";
} 
elseif ($hora > 20 or $hora < 6) {
    echo "Buenas noches.";
}

?>