<?php

$num = 7;
$primo = true;

for ($n = 2; $n < $num; $n++) {
    if ($num % $n == 0) {
        $primo = false;
    }
}

if ($primo) {
    echo "El número introducido en la variable es primo.";
}
else {
    echo "El número introducido en la variable no es primo.";
}
?>