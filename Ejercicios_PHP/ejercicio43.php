<?php

/*
Crear un array de números y mostrar la cantidad de números, la media de los impares y el mayor de los pares hasta 
que encuentre un número negativo.
*/

$array = [4, 7, 10, 3, 8, -1, 20];
$contador = 0;
$mayor = 0;
$sum_impar = 0;
$cont_impar = 0;

foreach ($array as $num) {
    if ($num < 0) {
    break;
    }
    $contador++;
    if ($num % 2 == 0) {
        if ($num > $mayor) {
            $mayor = $num;
        }
    }
    else {
        $sum_impar = $sum_impar + $num;
        $cont_impar++;
    }
}
echo "Hay $contador números en el array.<br>";

if ($cont_impar > 0) { // solo divide si hay algún impar
    $med_imp = $sum_impar / $cont_impar;
    echo "La media de los impares es $med_imp.<br>"; 
}
else {
    echo "La media de los impares es erronea.<br>";
}

echo "El número mayor de los pares es $mayor.<br>";
?>