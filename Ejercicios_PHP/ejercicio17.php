<?php

/*
Crear un array multidimensional de nombres y sueldos. Mostrar su suma y cuántos hay mayores de 1000 € y quiénes son.
*/

$array = [
    ["nombre" => "Juan", "sueldo" => 2100],
    ["nombre" => "Lola", "sueldo" => 1300],
    ["nombre" => "Pep", "sueldo" => 3500],
    ["nombre" => "Lluís", "sueldo" => 300]
];

$sueldo = 0;
$mayores = 0;

echo "Sueldos mayores de 1000 €:<br>";

foreach ($array as $emp) {
    if ($emp["sueldo"] > 1000) {
        echo $emp["nombre"] . "<br>";
        $mayores++;
    }
$sueldo = $sueldo + $emp["sueldo"];
}

echo "La suma de los sueldos es $sueldo €.<br>";
echo "Hay $mayores personas con un sueldo mayor de 1000 €.";

?>