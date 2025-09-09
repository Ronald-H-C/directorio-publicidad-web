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
        // Cambiar el estado del usuario a "activo"
        $sql = "UPDATE usuarios SET estado = 'activo' WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $usuario_id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirigir con un mensaje de éxito
        header('Location: UsuariosDeshabilitados.php?mensaje=usuario_habilitado');
        exit();
    } catch (PDOException $e) {
        die("Error al habilitar el usuario: " . $e->getMessage());
    }
} else {
    header('Location: UsuariosDeshabilitados.php?mensaje=error');
    exit();
}
