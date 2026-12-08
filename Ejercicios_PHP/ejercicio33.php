<?php

/*
Muestra los números múltiplos de 5 de 0 a 100 utilizando un bucle while.
*/

$num = 0;

while ($num <= 100) {
    if ($num%5 == 0) {
        echo "$num ";
    }
$num++;
}

?>