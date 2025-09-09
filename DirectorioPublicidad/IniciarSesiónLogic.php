<?php
session_start();
require_once 'Conexion.php'; // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar entradas
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $password = trim($_POST['password']);

    if (!$email || empty($password)) {
        $_SESSION['error'] = "Todos los campos son obligatorios y el correo debe ser válido.";
        header('Location: IniciarSesión.php');
        exit();
    }

    try {
        // Obtener usuario por correo electrónico
        $sql = "SELECT id, nombre_usuario, contrasena, rol, estado, fecha_vencimiento FROM usuarios WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Validar contraseña
            if (password_verify($password, $user['contrasena'])) {
                // Verificar el estado de la cuenta
                $estado = $user['estado'];
                $fechaVencimiento = $user['fecha_vencimiento'] ? strtotime($user['fecha_vencimiento']) : null;
                $hoy = time();

                if ($estado === 'activo') {
                    if ($fechaVencimiento && $fechaVencimiento > $hoy) {
                        // Inicio de sesión exitoso
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['nombre_usuario'] = $user['nombre_usuario'];
                        $_SESSION['rol'] = $user['rol'];

                        // Redirigir según el rol
                        $destino = $user['rol'] === 'administrador' ? 'Administrador.php' : 'index.php';
                        header("Location: $destino");
                        exit();
                    } else {
                        // Cuenta activa pero con plan vencido
                        $_SESSION['user_id'] = $user['id']; // Establecer el ID del usuario en la sesión
                        $_SESSION['error'] = "Tu plan ha vencido. Por favor, renueva para continuar.";
                        header("Location: RenovacionPlanExpirados.php");
                        exit();
                    }
                } elseif ($estado === 'pendiente') {
                    // Cuenta pendiente
                    $_SESSION['error'] = "Tu registro está pendiente de aprobación. Por favor, espera la activación.";
                } elseif ($estado === 'inactivo') {
                    // Cuenta inactiva
                    $_SESSION['user_id'] = $user['id']; // Establecer el ID del usuario en la sesión
                    $_SESSION['error'] = "Tu cuenta está inactiva. Por favor, adquiere un nuevo plan para reactivarla.";
                    header("Location: RenovacionPlanExpirados.php");
                    exit();
                } else {
                    // Estado desconocido
                    $_SESSION['error'] = "Estado de cuenta no válido. Contacta al soporte técnico.";
                }
            } else {
                // Contraseña incorrecta
                $_SESSION['error'] = "Correo o contraseña incorrectos.";
            }
        } else {
            // Usuario no encontrado
            $_SESSION['error'] = "Correo o contraseña incorrectos.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Ocurrió un error en el sistema. Por favor, intenta más tarde.";
        error_log("Error en la consulta: " . $e->getMessage());
    }

    // Redirigir en caso de error
    header('Location: IniciarSesión.php');
    exit();
} else {
    // Acceso no autorizado
    $_SESSION['error'] = "Acceso no autorizado.";
    header('Location: IniciarSesión.php');
    exit();
}
