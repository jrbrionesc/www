<?php
/*
Crea un pequeño programa en PHP que contenga un número entero almacenado en una variable 
$numero y muestre un mensaje indicando si dicho número pertenece al conjunto de los pares o 
al de los impares. El programa debe insertar un mensaje con el resultado en un título h2. 
Prueba que funciona correctamente dándole diferentes valores a la variable $numero. 
Ejemplo: ($numero = 13) Mensaje dentro del h2: "El número 13 es un número impar" 
*/
$numero = 29;

if ($numero%2==0) {
    echo "<h2>El numero $numero es par</h2>";
}   else {
    echo "<h2>El numero $numero es impar</h2>";
}
?>