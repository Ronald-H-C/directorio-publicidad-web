<?php
// Incluir conexión
require 'Conexion.php';

$mensaje = ''; // Variable para mostrar mensajes

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener datos del formulario
    $nombre_completo = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $numero_telefono = trim($_POST['phone'] ?? '');
    $mensajeFormulario = trim($_POST['message'] ?? '');

    if (!empty($nombre_completo) && !empty($email) && !empty($mensajeFormulario)) {
        try {
            $sql = "INSERT INTO mensajes_contacto (nombre_completo, email, numero_telefono, mensaje) 
                    VALUES (:nombre_completo, :email, :numero_telefono, :mensaje)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre_completo' => $nombre_completo,
                ':email' => $email,
                ':numero_telefono' => $numero_telefono,
                ':mensaje' => $mensajeFormulario,
            ]);
            $mensaje = '<div class="alert alert-success">¡Mensaje enviado exitosamente!</div>';
        } catch (PDOException $e) {
            $mensaje = '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    } else {
        $mensaje = '<div class="alert alert-danger">Por favor, completa todos los campos obligatorios.</div>';
    }
}
