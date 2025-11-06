<?php
echo "<h1>Hola món!.</h1>";
$host = "localhost";   // o l'IP del servidor de MySQL
$user = "root";      // usuari de la base de dades
$pass = "rootpass"; // contrasenya de la base de dades
$db   = "mydb";    // nom de la base de dades

// Connexió
// Connecting, selecting database
$link = mysql_connect('127.0.0.1', 'root', 'rootpass')
    or die('Could not connect: ' . mysql_error());
echo 'Connected successfully';
mysql_select_db('gerard') or die('Could not select database');
?>
