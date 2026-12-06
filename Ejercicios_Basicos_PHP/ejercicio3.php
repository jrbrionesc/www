<?php
/*
Elabora un programa en PHP que muestre un menú con varias opciones numeradas dentro de una estructura de lista en HTML 
(etiquetas ul y li): (1) mostrar la fecha y hora actual (por ejemplo 29/11/2025 – 11:27), (2) escribir el saludo 
"¡Ave César, los que van a morir te saludan! " y (0) salir del menú con el mensaje "Sayonara, baby". 
Tras elegir una opción, el programa debe ejecutar la acción correspondiente y mostrar el mensaje adecuado.
*/

$opcion = 1;
date_default_timezone_set("Europe/Madrid");

echo    "<ul>
            <li>(1)</li>
            <li>(2)</li>
            <li>(3)</li>
        </ul>";
if ($opcion == 1) {
    echo date("d/m/Y H:i");
}
elseif ($opcion == 2) {
    echo "¡Ave César, los que van a morir te saludan!";
}
elseif ($opcion == 3) {
    echo "Sayonara, baby";
}
else
    echo "La opción indicada no es correcta."
?>