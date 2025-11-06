<?php
//Fes un programa que et demani tres números i surti per pantalla el número més gran.
$numero1 = 5;
$numero2 = 9;
$numero3 = 12;

if ($numero1 > $numero2 && $numero1 > $numero3) {
    echo "El número més gran és: " . $numero1;
} elseif ($numero2 > $numero1 && $numero2 > $numero3) {
    echo "El número més gran és: " . $numero2;
} else {
    echo "El número més gran és: " . $numero3;
}

?>