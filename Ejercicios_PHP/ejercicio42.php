<?php

/*
Escribe un programa que obtenga los números enteros comprendidos entre dos números introducidos en dos variables 
y validados como distintos. El programa debe empezar por el menor de los enteros introducidos e ir incrementando 
de 7 en 7.
*/

$var1 = 129;
$var2 = 23;

if ($var1 != $var2) {
    if ($var1 < $var2) {
        $menor = $var1;
        $mayor = $var2;
    }
    else {
        $menor = $var2;
        $mayor = $var1;
    }
    for ($num = $menor; $num <= $mayor; $num+=7) {
        echo "$num ";
    }
}
else {
    echo "Introduce dos números distintos.";
}

?>