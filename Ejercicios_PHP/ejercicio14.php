<?php

/*
Diseñar una página que muestre el producto de los 10 primeros números impares.
*/

$producto = 1;

for ($num = 1; $num <= 19; $num += 2) {
    $producto = $producto * $num;
}

echo "El producto de los 10 primeros números impares es $producto";

?>