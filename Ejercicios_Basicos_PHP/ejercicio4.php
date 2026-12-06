<?php
/*
Realiza un programa PHP que genere en pantalla una tabla con borde (<table>) con una sola fila que contenga una 
secuencia de números ascendentes comenzando en 1 y finalizando en un número definido en una variable $limite.  
Ejemplo: ($limite = 5) 1 2 3 4 5 
*/

$limite = 14;

echo "<table border='1'><tr>";

for ($num = 1; $num <= $limite; $num++) {
    echo  "<td>$num</td>";
}

echo "</tr></table>";

?>