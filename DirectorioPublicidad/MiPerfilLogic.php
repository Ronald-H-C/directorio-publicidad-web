<?php
session_start();
include('Conexion.php');

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: IniciarSesion.php");
    exit();
}

$usuario_id = $_SESSION['user_id'];

if ($_POST['accion'] === 'editar_informacion') {
    // Validar contraseña actual
    $password_actual = $_POST['password_actual'];
    $stmt = $pdo->prepare("SELECT contrasena FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $hash = $stmt->fetchColumn();

    if (!password_verify($password_actual, $hash)) {
        header("Location: MiPerfil.php?mensaje_informacion=Contraseña actual incorrecta.");
        exit();
    }

    // Actualizar datos
    $nombre_completo = $_POST['nombre_completo'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $email = $_POST['email'];
    $numero_contacto = $_POST['numero_contacto'];

    $stmt = $pdo->prepare("UPDATE usuarios SET nombre_completo = ?, nombre_usuario = ?, email = ?, numero_contacto = ? WHERE id = ?");
    $stmt->execute([$nombre_completo, $nombre_usuario, $email, $numero_contacto, $usuario_id]);

    // Redirigir con mensaje de éxito
    header("Location: MiPerfil.php?mensaje_informacion=Información actualizada correctamente.");
    exit();
} elseif ($_POST['accion'] === 'cambiar_contrasena') {
    // Validar contraseñas
    $password_actual = $_POST['password_actual'];
    $nueva_password = $_POST['nueva_password'];
    $confirmar_password = $_POST['confirmar_password'];

    if ($nueva_password !== $confirmar_password) {
        header("Location: MiPerfil.php?mensaje_contrasena=Las contraseñas no coinciden.");
        exit();
    }

    if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $nueva_password)) {
        header("Location: MiPerfil.php?mensaje_contrasena=La contraseña no cumple con los estándares de seguridad.");
        exit();
    }

    $stmt = $pdo->prepare("SELECT contrasena FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $hash = $stmt->fetchColumn();

    if (!password_verify($password_actual, $hash)) {
        header("Location: MiPerfil.php?error_contrasena=Contraseña actual incorrecta.");
        exit();
    }

    // Actualizar contraseña
    $hash_nuevo = password_hash($nueva_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
    $stmt->execute([$hash_nuevo, $usuario_id]);

    // Redirigir con mensaje de éxito
    header("Location: MiPerfil.php?mensaje_contrasena=Contraseña actualizada correctamente.");
    exit();
}
