<?php
$hostname = "mysql-ahorarevista.alwaysdata.net";
$user = "394822";
$password = "ahorarevista123$$$";
$bbdd = "ahorarevista_db";
// $hostname = "localhost";
// $user = "root";
// $password = "";
// $bbdd = "directorio3";
try {
    $pdo = new PDO("mysql:host=$hostname;dbname=$bbdd", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
