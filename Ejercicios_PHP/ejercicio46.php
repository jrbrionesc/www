<?php

/*
Escribe una página que calcule el precio final de un producto según su base imponible (precio antes de impuestos), 
el tipo de IVA aplicado (general, reducido o superreducido) y el código promocional. Los tipos de IVA general, 
reducido y superreducido son del 21 %, 10 % y 4 % respectivamente. Los códigos promocionales pueden ser nopro, 
mitad, meno5 o 5porc, que significan respectivamente que no se aplica promoción, que el precio se reduce a la mitad, 
que se descuentan 5 euros o que se descuenta el 5 %. La base imponible, el tipo de IVA y el código promocional se 
almacenarán en tres variables.

Ejemplo:

Introduzca la base imponible: 25
Introduzca el tipo de IVA (general, reducido o superreducido): reducido
Introduzca el código promocional (nopro, mitad, meno5 o 5porc): mitad

Base imponible: 25.00
Cód. promo. (mitad): -12.50
IVA (10 %): 1.25
Precio con IVA: 13.75
TOTAL: 13.75
*/

$base = 47;
$tipo = "reducido";
$cod_pro = "mitad";

if ($tipo == "general") {
    $porcentaje = 21;
}
elseif ($tipo == "reducido") {
    $porcentaje = 10;
}
elseif ($tipo == "superreducido") {
    $porcentaje = 4;
}
else {
    echo "Escribe un tipo de IVA válido.<br>";
}

if ($cod_pro == "nopro") {
    $descuento = 0;
}
elseif ($cod_pro == "mitad") {
    $descuento = $base / 2;
}
elseif ($cod_pro == "meno5") {
    $descuento = 5;
}
elseif ($cod_pro == "5porc") {
    $descuento = $base * 0.05;
}
else {
    echo "Escribe un código válido.<br>";
}

$base_desc = $base - $descuento;
$iva = $base_desc * $porcentaje / 100;
$total = $base_desc + $iva;

echo "Base imponible: " . number_format($base, 2) . "<br>";
echo "Cód. promo. ($cod_pro): -" . number_format($descuento, 2) . "<br>";
echo "IVA ($porcentaje %): " . number_format($iva, 2) . "<br>";
echo "Precio con IVA: " . number_format($total, 2) . "<br>";
echo "TOTAL: " . number_format($total, 2) . "<br>";

?>