<?php

/*
Crear un array con 5 números e indicar cuáles son múltiplos de 3.
*/

$array = [7, 18, 45, 34, 98];

foreach ($array as $num) {
    if ($num %3 == 0) {
        echo "El número $num es múltiplo de 3<br>";
    }
}

?>