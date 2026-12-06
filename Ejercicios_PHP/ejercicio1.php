<?php
/*
2.1	Ejercicio 1. Transforma el siguiente bucle for en un bucle while:
for ($i=5; $i<15; $i++) { echo $i."<br>"; }
*/

$i=5;
echo "<table border = 3><tr>";
while ($i<15) {
    echo "<td>$i</td>";
    $i++;
}
echo "</tr></table>";
?>