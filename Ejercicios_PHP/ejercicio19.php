<?php

/*
Introducir un valor en una variable n (que debe estar entre 0 y 10) y mostrar la tabla de multiplicar de dicho número.
*/

$n = 0;


if ($n < 0 or $n > 10) {
    echo "El número no está entre 0 y 10";
} else {
    echo "Tabla del $n<br>";
    echo "<br>";
    for ($num = 1; $num <= 10; $num++) {
        $result = $num * $n;
        echo "$num x $n = $result<br>";
    }
}
?>