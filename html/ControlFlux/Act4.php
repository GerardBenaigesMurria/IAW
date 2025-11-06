<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Aprovat o Suspes</title>
</head>
<body>
    <h2>Introdueix un número del 1 al 10</h2>
    <form method="post">
        <input type="number" name="numero" required>
        <button type="submit">Comprova</button>
    </form>

<?php
/*
He comprovat els numeros:
-2: m'ha donat més petit que 0
1: m'ha donat suspes
5: m'ha donat aprovat
10: m'ha donat aprovat
16: m'ha donat més gran que 10
No hem permet ficar una lletra
*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero = $_POST["numero"];

        if (is_numeric($numero) ) {
            if($numero > 10) {
                echo "<p>El teu numero es més gran que 10</p>";
            }
            if($numero < 0){
                echo "<p>El teu numero es més petit que 0</p>";
            }
            if ($numero >= 5 && $numero <= 10) {
                echo "<p>Estas aprovat</p>";
            } if ($numero < 5 && $numero > 0) {
                echo "<p>Estas suspes</p>";
            }
        } else {
            echo "<p>No has introduït un número vàlid.</p>";
        }
    }
    ?>

</body>