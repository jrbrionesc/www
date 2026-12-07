<?php

/*
Realiza una página que calcule la media de tres notas introducidas en un array y nos diga la nota del boletín 
(insuficiente, suficiente, bien, notable o sobresaliente).
*/

$notas = [11, 11, 11];
$total = 0;

foreach ($notas as $not) {
    $total = $total + $not;
}

$media = round ($total / count($notas), 2);

if ($media > 10) {
    echo "Error, las notas tienen que estar comprendidas entre 0 y 10.";
}
elseif ($media < 5) {
        echo "La nota del boletín es $media, es un insuficiente";
    }
elseif ($media < 6) {
        echo "La nota del boletín es $media, es un suficiente";
    }
elseif ($media < 7) {
        echo "La nota del boletín es $media, es un bien";
    }
elseif ($media < 9) {
        echo "La nota del boletín es $media, es un notable.";
    }
else {
        echo "La nota del boletín es $media, es un sobresaliente.";
    }

?>