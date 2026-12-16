<?php

/*
Escribe un programa que diga si un número introducido en una variable es o no primo. Un número primo es aquel 
que solo es divisible entre él mismo y la unidad.
*/

$num = 7;
$primo = true;

for ($n = 2; $n < $num; $n++) {
    if ($num % $n == 0) {
        $primo = false;
    }
}

if ($primo AND $num > 1) {
    echo "El número $num es primo.";
}
else {
    echo "El número $num no es primo.";
}
?>