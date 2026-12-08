<?php

/*
Muestra los números múltiplos de 5 de 0 a 100 utilizando un bucle do-while.
*/

$num = 0;

do {
    if ($num%5 == 0){
    echo "$num ";
}
    $num++;
} while ($num <= 100);

?>