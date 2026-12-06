<?php

/*

Programa que muestre en pantalla la tabla de multiplicar del 1 al 10 con el formato:

*/

$numtabla=2;

echo "Tabla del $numtabla<br>
      *********<br>";


for ($num = 1; $num <= 10; $num++) {
$resultado = $num * $numtabla;
echo "$numtabla x $num = $resultado<br>";
}

echo "......<br>";

?>