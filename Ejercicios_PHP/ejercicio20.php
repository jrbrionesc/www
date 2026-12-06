<?php

/*
Una empresa necesita una página para gestionar las facturas. En cada factura figura: el código del artículo, 
la cantidad vendida en litros y el precio por litro. Se pide introducir en un array multidimensional 5 facturas e indicar 
la facturación total, la cantidad en litros vendidos del artículo 1 y cuántas facturas se emitieron de más de 600 €.
*/

$facturas = [
    ["cod_art" => "ART001", "cantidad" => 223, "precio" => 80.45],
    ["cod_art" => "ART001", "cantidad" => 48, "precio" => 143.45],
    ["cod_art" => "ART002", "cantidad" => 89, "precio" => 0.39],
    ["cod_art" => "ART003", "cantidad" => 136, "precio" => 20.43],
    ["cod_art" => "ART004", "cantidad" => 345, "precio" => 260.82]
];

$fact_total=0;
$cant_litros=0;
$fact_600=0;

foreach ($facturas as $fact) {
    $importe= $fact["cantidad"] * $fact["precio"];
    $fact_total = $fact_total + $importe;
    if ($fact["cod_art"] == "ART001"){
        $cant_litros = $cant_litros + $fact["cantidad"];
    }
    if ($importe > 600) {
        $fact_600++;
    }
}

echo "La facturación total es de $fact_total €.<br>";
echo "La cantidad de litros vendidos del artículo 1 es de $cant_litros litros.<br>";
echo "Se han emitido $fact_600 facturas de más de 600 €<br>";

?>