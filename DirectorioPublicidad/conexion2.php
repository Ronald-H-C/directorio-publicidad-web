<?php
// La URL de conexión (puede venir de un archivo .env o configurarse directamente aquí)
$database_url = "mysql://394822:ahorarevista123$$$@mysql-ahorarevista.alwaysdata.net/ahorarevista_db";

// Parsear la URL para extraer los componentes
$components = parse_url($database_url);

// Extraer las partes necesarias
$host = $components['host'];           // mysql-ahorarevista.alwaysdata.net
$user = $components['user'];           // root
$password = $components['pass'];       // Gerardoxd21
$dbname = ltrim($components['path'], '/'); // ahorasinlimite

try {
    // Crear la conexión PDO (sin puerto, usa el predeterminado)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);

    // Configurar opciones de PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexión exitosa a la base de datos.";
} catch (PDOException $e) {
    // Manejo de errores
    echo "Error de conexión: " . $e->getMessage();
}
