<?php
/*
Crea un programa en PHP que genere las tablas de multiplicar de un conjunto de números definidos entre $numTabla. 
La tabla debe incluir los resultados desde multiplicarlo por 1 hasta por 10, mostrando cada operación y su respectivo 
resultado de manera ordenada en un elemento tabla HTML (<table>) y centrado horizontalmente dentro de cada celda. 
Ejemplo: ($numTabla = 3) 
*/

$numTabla = 5;

echo "<table border = 2>";

for ($num = 1; $num <= 10; $num++) {
    $resultado = $num * $numTabla;
    echo "<tr>
            <td style='text-align:center'>$num x $numTabla = $resultado</td>
          </tr>";
}

echo "</table>";

?>