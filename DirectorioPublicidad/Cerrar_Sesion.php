<?php
session_start();
include('Conexion.php'); // Incluye la conexión PDO
session_unset(); // Elimina todas las variables de sesión
session_destroy(); // Destruye la sesión
header('Location: index.php'); // Redirige al inicio
exit();
