<?php

/*
Realiza un programa que nos diga cuántos dígitos tiene un número introducido en una variable.
*/

$num = 843;
$contador = 0;

while ($num > 0) {
    $num = intdiv($num, 10);
    $contador++;
}

echo "El número introducido tiene $contador dígito/s.";

?>