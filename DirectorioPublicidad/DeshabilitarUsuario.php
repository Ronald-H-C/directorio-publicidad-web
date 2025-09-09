<?php
session_start();
include('Conexion.php');

// Verificar que el usuario sea un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}

// Verificar que se haya recibido un ID de usuario
if (isset($_GET['id'])) {
    $usuario_id = $_GET['id'];

    try {
        // Cambiar el estado del usuario a "inactivo"
        $sql = "UPDATE usuarios SET estado = 'inactivo' WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $usuario_id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirigir de vuelta a la página de gestionar usuarios con un mensaje de éxito
        header('Location: GestionarUsuarios.php?mensaje=usuario_deshabilitado');
        exit();
    } catch (PDOException $e) {
        die("Error al deshabilitar el usuario: " . $e->getMessage());
    }
} else {
    header('Location: GestionarUsuarios.php?mensaje=error');
    exit();
}
