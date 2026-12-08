<?php

/*
Escribe un programa que nos diga el horóscopo a partir del día y el mes de nacimiento. Tendremos en cuenta las fechas:

Aries: 21 de marzo hasta 20 de abril.
Tauro: 21 de abril hasta 21 de mayo.
Géminis: 22 de mayo hasta 21 de junio.
Cáncer: 22 de junio hasta 22 de julio.
Leo: 23 de julio hasta 23 de agosto.
Virgo: 24 de agosto hasta 23 de septiembre.
Libra: 24 de septiembre hasta 23 de octubre.
Escorpio: 24 de octubre hasta 22 de noviembre.
Sagitario: 23 de noviembre hasta 21 de diciembre.
Capricornio: 22 de diciembre hasta 20 de enero.
Acuario: 21 de enero hasta 18 de febrero.
Piscis: 19 de febrero hasta 20 de marzo.

Ayuda:

Si el mes es 1 y el día menor de 21, el horóscopo es Capricornio; si no, Acuario.
Si el mes es 2 y el día menor de 20, el horóscopo es Acuario; si no, Piscis.
Si el mes es 3 y el día menor de 21, el horóscopo es Piscis; si no, Aries.
Si el mes es 4 y el día menor de 21, el horóscopo es Aries; si no, Tauro.
Si el mes es 5 y el día menor de 20, el horóscopo es Tauro; si no, Géminis.
Si el mes es 6 y el día menor de 22, el horóscopo es Géminis; si no, Cáncer.
Si el mes es 7 y el día menor de 22, el horóscopo es Cáncer; si no, Leo.
Si el mes es 8 y el día menor de 24, el horóscopo es Leo; si no, Virgo.
Si el mes es 9 y el día menor de 23, el horóscopo es Virgo; si no, Libra.
Si el mes es 10 y el día menor de 23, el horóscopo es Libra; si no, Escorpio.
Si el mes es 11 y el día menor de 23, el horóscopo es Escorpio; si no, Sagitario.
Si el mes es 12 y el día menor de 21, el horóscopo es Sagitario; si no, Capricornio.
*/

$dia=10;
$mes=12;

if ($dia > 31 OR $mes > 12 OR $dia < 1 OR $mes < 1) {
    echo "El dia o mes introducido no es correcto.";
}
elseif ($mes == 1 ) {
    if ($dia < 21) {
        echo "El horóscopo es Capricornio.";
    }
    else {
        echo "El horóscopo es Acuario.";
    }
}
elseif ($mes == 2 ) {
    if ($dia < 20) {
        echo "El horóscopo es Acuario.";
    }
    else {
        echo "El horóscopo es Piscis.";
    }
}
elseif ($mes == 3 ) {
    if ($dia < 21) {
        echo "El horóscopo es Piscis.";
    }
    else {
        echo "El horóscopo es Aries.";
    }
}
elseif ($mes == 4 ) {
    if ($dia < 21) {
        echo "El horóscopo es Aries.";
    }
    else {
        echo "El horóscopo es Tauro.";
    }
}
elseif ($mes == 5 ) {
    if ($dia < 20) {
        echo "El horóscopo es Tauro.";
    }
    else {
        echo "El horóscopo es Géminis.";
    }
}
elseif ($mes == 6 ) {
    if ($dia < 22) {
        echo "El horóscopo es Géminis.";
    }
    else {
        echo "El horóscopo es Cáncer.";
    }
}
elseif ($mes == 7 ) {
    if ($dia < 22) {
        echo "El horóscopo es Cáncer.";
    }
    else {
        echo "El horóscopo es Leo.";
    }
}
elseif ($mes == 8 ) {
    if ($dia < 24) {
        echo "El horóscopo es Leo.";
    }
    else {
        echo "El horóscopo es Virgo.";
    }
}
elseif ($mes == 9 ) {
    if ($dia < 23) {
        echo "El horóscopo es Virgo.";
    }
    else {
        echo "El horóscopo es Libra.";
    }
}
elseif ($mes == 10 ) {
    if ($dia < 23) {
        echo "El horóscopo es Libra.";
    }
    else {
        echo "El horóscopo es Escorpio.";
    }
}
elseif ($mes == 11 ) {
    if ($dia < 23) {
        echo "El horóscopo es Escorpio.";
    }
    else {
        echo "El horóscopo es Sagitario.";
    }
}
elseif ($mes == 12 ) {
    if ($dia < 21) {
        echo "El horóscopo es Sagitario.";
    }
    else {
        echo "El horóscopo es Capricornio.";
    }
}

?>