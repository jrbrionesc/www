<?php

/*
Realiza un programa que sume los 100 números siguientes a un número entero y positivo introducido en una variable. 
Se debe comprobar que el dato introducido en la variable es correcto (que es un número positivo).
*/

$num = 35;
$suma = 0;

if ($num > 0) {
   for ($n = $num + 1; $n <= $num + 100; $n++) {
    $suma = $suma + $n;
   }
echo "La suma de los 100 números siguientes a $num es $suma.";
}
else {
    echo "Introduce un número positivo.";
}

?>