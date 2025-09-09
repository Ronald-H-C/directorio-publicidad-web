<?php
session_start();

// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}

include('Conexion.php');

// Verifica si se proporcionó un ID válido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID de la publicidad no proporcionado.");
}

$publicidad_id = $_GET['id'];

try {
    // Cambia el estado de la publicidad a deshabilitado
    $sql = "UPDATE publicidades SET estado = 0 WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $publicidad_id, PDO::PARAM_INT);
    $stmt->execute();

    // Redirige a la página de gestión con un mensaje de éxito
    header('Location: GestionarPublicidades.php?mensaje=servicio_deshabilitado');
    exit();
} catch (PDOException $e) {
    // Redirige con un mensaje de error en caso de fallo
    header('Location: GestionarPublicidades.php?mensaje=error_deshabilitar');
    exit();
}
