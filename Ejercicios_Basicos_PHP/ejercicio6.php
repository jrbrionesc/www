<?php

/* Construye un programa PHP que almacene en un array asociativo la siguiente colección de productos junto con su precio:
Manzana - 1.20, Pan - 0.80, Leche - 1.50, Huevos - 2.00, Queso - 3.25, Tomate - 0.95 Debes hacer que se muestre como una 
lista ordenada (etiquetas HTML ol y li) donde aparezca el nombre de cada producto acompañado de su precio.
*/

$productos = [
    "Manzana" => 1.20,
    "Pan"  => 0.80,
    "Leche" => 1.50,
    "Huevos" => 2.00,
    "Queso" => 3.25,
    "Tomate" => 0.95
];

echo "<ol>";
    foreach ($productos as $producto => $precio) {
        $preciobonito = number_format($precio, 2);
        echo "<li>$producto - $preciobonito €</li>";
    }
echo "</ol>";
?>