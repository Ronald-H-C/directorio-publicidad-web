<?php
session_start();
require_once 'Conexion.php';  // Asegúrate de que la conexión esté bien configurada

// Procesar el formulario si se envía con el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recuperar los datos del formulario
    $nombre_completo = trim($_POST['nombre_completo']);
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $email = trim($_POST['email']);
    $contrasena = $_POST['contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    $numero_contacto = trim($_POST['numero_contacto']);

    // Guardar los datos del formulario en la sesión para usar en MiPlan.php
    $_SESSION['nombre_completo'] = $nombre_completo;
    $_SESSION['nombre_usuario'] = $nombre_usuario;
    $_SESSION['email'] = $email;
    $_SESSION['contrasena'] = $contrasena;
    $_SESSION['confirmar_contrasena'] = $confirmar_contrasena;
    $_SESSION['numero_contacto'] = $numero_contacto;

    // Validaciones en el servidor

    // Verificar que todos los campos sean completos
    if (empty($nombre_completo) || empty($nombre_usuario) || empty($email) || empty($contrasena) || empty($confirmar_contrasena) || empty($numero_contacto)) {
        $_SESSION['error'] = "Todos los campos son obligatorios.";
        header('Location: Registrarse.php');
        exit();
    }

    // Validar el formato del correo electrónico
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "El correo electrónico no es válido.";
        header('Location: Registrarse.php');
        exit();
    }

    // Verificar que las contraseñas coincidan
    if ($contrasena !== $confirmar_contrasena) {
        $_SESSION['error'] = "Las contraseñas no coinciden.";
        header('Location: Registrarse.php');
        exit();
    }

    // Validar que la contraseña tenga al menos 8 caracteres, con letras y números
    if (strlen($contrasena) < 8 || !preg_match('/[A-Za-z]/', $contrasena) || !preg_match('/[0-9]/', $contrasena)) {
        $_SESSION['error'] = "La contraseña debe tener al menos 8 caracteres, incluir letras y números.";
        header('Location: Registrarse.php');
        exit();
    }
    // Validar que el número de contacto tenga un '+' opcional y entre 7 y 15 dígitos
    if (!preg_match('/^\+?\d{7,15}$/', $numero_contacto)) {
        $_SESSION['error'] = "El número de contacto no es válido. Debe comenzar con un '+' opcional seguido de entre 7 y 15 dígitos.";
        header('Location: Registrarse.php');
        exit();
    }


    // Validar que el nombre de usuario no exista en la base de datos
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE nombre_usuario = :nombre_usuario");
    $stmt->execute(['nombre_usuario' => $nombre_usuario]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['error'] = "El nombre de usuario ya está registrado.";
        header('Location: Registrarse.php');
        exit();
    }

    // Validar que el correo electrónico no exista en la base de datos
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['error'] = "El correo electrónico ya está registrado.";
        header('Location: Registrarse.php');
        exit();
    }

    // Validar que el nombre completo no exista en la base de datos
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE nombre_completo = :nombre_completo");
    $stmt->execute(['nombre_completo' => $nombre_completo]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['error'] = "El nombre completo ya está registrado.";
        header('Location: Registrarse.php');
        exit();
    }

    // Si todo es válido, redirigir a MiPlan.php para seleccionar un plan
    header("Location: MiPlan.php");
    exit();
}
