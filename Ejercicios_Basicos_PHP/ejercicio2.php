<?php
/*
Diseña un programa PHP que evalúe una nota numérica comprendida entre 0 y 10 y muestre un mensaje descriptivo 
en negrita dentro de un elemento párrafo de HTML. Debe distinguir entre suspendido (menos de un 5), 
aprobado (nota de 5), bien (6), notable (7 y 8), sobresaliente (9) y matrícula de honor (10). 
Ejemplo: ($nota = 7) Mensaje dentro del párrafo (en negrita): "Tienes un notable en tu examen"
*/

$nota=-3;

if ($nota >= 0 AND $nota < 5) {
    echo "<p><b>Has suspendido tu examen con un $nota</b></p>";
}
elseif ($nota == 5) {
    echo "<p><b>Has aprobado tu examen con un $nota</b></p>";
}
elseif ($nota == 6) {
    echo "<p><b>Tienes un bien en tu examen con un $nota</b></p>";
}
elseif ($nota > 6 AND $nota < 9) {
    echo "<p><b>Tienes un notable en tu examen con un $nota</b></p>";
}
elseif ($nota == 9) {
    echo "<p><b>Tienes un sobresaliente en tu examen con un $nota</b></p>";
}
elseif ($nota == 10) {
    echo "<p><b>Tienes matricula de honor en tu examen con un $nota</b></p>";
}
else {
    echo "<p><b>La nota $nota no es correcta</b></p>";
}
?>