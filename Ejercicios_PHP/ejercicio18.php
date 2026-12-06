<?php

/*
Dadas las edades y alturas de 5 alumnos introducidos en un array, mostrar la edad y la estatura media, 
la cantidad de alumnos mayores de 18 años y la cantidad de alumnos que miden más de 1.75.
*/

$alumnos = [
    ["nombre" => "Juan", "edad" => 35, "altura" => 1.78],
    ["nombre" => "Miguel", "edad" => 65, "altura" => 1.88],
    ["nombre" => "Pedro", "edad" => 23, "altura" => 2.18],
    ["nombre" => "Roberto", "edad" => 17, "altura" => 1.48],
    ["nombre" => "Guillermo", "edad" => 49, "altura" => 1.50]
];

$suma_edad = 0;
$suma_altura = 0;
$mayores18 = 0;
$mas_altos175 = 0;

foreach ($alumnos as $alu) {
    $suma_edad = $suma_edad + $alu["edad"];
    $suma_altura = $suma_altura + $alu["altura"];
    if ($alu["edad"] > 18) {
        $mayores18++;
    }
    if ($alu["altura"] > 1.75) {
        $mas_altos175++;
    }
}

$med_edad = $suma_edad / count($alumnos);
$med_altura = round($suma_altura / count($alumnos), 2);

echo "La edad media de los alumnos es $med_edad<br>";
echo "La altura media de los alumnos es $med_altura<br>";
echo "La cantidad de alumnos mayores de 18 años es de $mayores18<br>";
echo "La cantidad de alumnos mas altos que 1.75 es de $mas_altos175<br>";

?>