<?php

/*
Muestra los números múltiplos de 5 de 0 a 100 utilizando un bucle for.
*/

for ($num = 0; $num <= 100; $num++) {
    if ($num%5 == 0) {
        echo "$num ";
    }
}

?>