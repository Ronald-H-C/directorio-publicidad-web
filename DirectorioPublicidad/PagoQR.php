<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once 'Conexion.php'; // Conexión a la base de datos
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
// Verificar si los datos necesarios están en la sesión
if (!isset($_SESSION['plan_id'], $_SESSION['plan_nombre'], $_SESSION['plan_costo'], $_SESSION['nombre_completo'], $_SESSION['nombre_usuario'], $_SESSION['email'], $_SESSION['contrasena'], $_SESSION['numero_contacto'])) {
    header("Location: MiPlan.php");
    exit();
}

$plan_id = $_SESSION['plan_id'];
$plan_nombre = $_SESSION['plan_nombre'];
$plan_costo = $_SESSION['plan_costo'];
$nombre_completo = $_SESSION['nombre_completo'];
$nombre_usuario = $_SESSION['nombre_usuario'];
$email = $_SESSION['email'];
$contrasena = $_SESSION['contrasena'];
$numero_contacto = $_SESSION['numero_contacto'];

// Directorio donde se guardarán los comprobantes
$directorio_comprobantes = "uploads/comprobantes/";

// Asegurar que el directorio exista
if (!is_dir($directorio_comprobantes)) {
    mkdir($directorio_comprobantes, 0755, true);
}

// Procesar el formulario de pago
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['comprobante']['tmp_name'];
        $fileName = $_FILES['comprobante']['name'];
        $fileSize = $_FILES['comprobante']['size'];
        $fileType = $_FILES['comprobante']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

        if (in_array($fileExtension, $allowedfileExtensions)) {
            // Crear un nombre único para el archivo
            $nuevoNombreArchivo = uniqid('comprobante_', true) . '.' . $fileExtension;
            $dest_path = $directorio_comprobantes . $nuevoNombreArchivo;

            // Mover el archivo subido al directorio
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                try {
                    // Registrar al usuario con estado "inactivo"
                    $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

                    $pdo->beginTransaction();

                    // Insertar usuario en la tabla `usuarios`
                    $sqlUsuario = "INSERT INTO usuarios 
                    (nombre_completo, nombre_usuario, email, contrasena, numero_contacto, rol, estado, fecha_registro, plan_id) 
                    VALUES 
                    (:nombre_completo, :nombre_usuario, :email, :contrasena, :numero_contacto, :rol, :estado, NOW(), :plan_id)";

                    $stmtUsuario = $pdo->prepare($sqlUsuario);
                    $stmtUsuario->execute([
                        'nombre_completo' => $nombre_completo,
                        'nombre_usuario' => $nombre_usuario,
                        'email' => $email,
                        'contrasena' => $hashed_password,
                        'numero_contacto' => $numero_contacto,
                        'rol' => 'usuario',
                        'estado' => 'inactivo',
                        'plan_id' => $plan_id
                    ]);

                    $usuario_id = $pdo->lastInsertId(); // Obtener el ID del usuario recién creado

                    // Insertar registro del comprobante en la tabla `comprobantes_pagos`
                    $sqlComprobante = "INSERT INTO comprobantes_pagos 
                    (usuario_id, plan_id, imagen_comprobante, fecha_envio) 
                    VALUES 
                    (:usuario_id, :plan_id, :imagen_comprobante, NOW())";

                    $stmtComprobante = $pdo->prepare($sqlComprobante);
                    $stmtComprobante->execute([
                        'usuario_id' => $usuario_id,
                        'plan_id' => $plan_id,
                        'imagen_comprobante' => $dest_path
                    ]);

                    $pdo->commit();
                    //Enviar informacion al correo electronico
                    $mail = new PHPMailer(true);

                    $mail->isSMTP();                                            //Send using SMTP
                    $mail->Host       = 'smtp-ronald.alwaysdata.net';                     //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                    $mail->Username   = 'ronald@alwaysdata.net';                     //SMTP username
                    $mail->Password   = 'sebastian123$$$';                               //SMTP password
                    $mail->SMTPSecure = 'ssl';            //Enable implicit TLS encryption
                    $mail->Port       = 465;

                    $mail->setFrom('ronald@alwaysdata.net', 'Directoriobo.com');
                    $mail->addAddress('ericktamayo222@gmail.com');     //Add a recipient
                    // $mail->addAddress('ellen@example.com');               //Name is optional

                    // Cuerpo del correo al administrador
                    $mail->isHTML(true);
                    $mail->Subject = "Nuevo registro: $nombre_completo ha completado su pago";
                    $mail->Body = "
                        <h1>Nuevo registro de pago</h1>
                        <p>Hola Administrador,</p>
                        <p>Un nuevo usuario ha completado el pago para el plan <strong>$plan_nombre</strong> con un costo de <strong>\$$plan_costo</strong>.</p>
                        <p><strong>Detalles del usuario:</strong></p>
                        <ul>
                            <li><strong>Nombre Completo:</strong> $nombre_completo</li>
                            <li><strong>Nombre de Usuario:</strong> $nombre_usuario</li>
                            <li><strong>Email:</strong> $email</li>
                            <li><strong>Teléfono:</strong> $numero_contacto</li>
                            <li><strong>Plan seleccionado:</strong> $plan_nombre</li>
                            <li><strong>Costo:</strong> $plan_costo</li>
                            <li><strong>Comprobante de pago:</strong> <a href='$dest_path' target='_blank'>Ver comprobante</a></li>
                        </ul>
                        <p>Por favor revisa este registro.</p>
                    ";

                    $mail->send();  // Enviar correo al administrador

                    // Enviar correo al usuario (opcional, si también deseas notificar al usuario)
                    $mail->clearAddresses();
                    $mail->setFrom('ronald@alwaysdata.net', 'Directoriobo.com');
                    $mail->addAddress($email);  // Dirección del usuario

                    $mail->Subject = "Registro recibido: $nombre_completo";
                    $mail->Body = "
                       <h1>Registro Recibido</h1>
                        <p>Hola $nombre_completo,</p>
                        <p>Hemos recibido tu solicitud de registro para el plan <strong>$plan_nombre</strong> con un costo de <strong>\$$plan_costo</strong>.</p>
                        <p>Gracias por completar tu pago. Actualmente estamos procesando tu solicitud. Si no hay ninguna observación o inconveniente con el pago, tu cuenta será habilitada en un plazo de 24 horas.</p>
                        <p>Si tienes alguna pregunta o problema, no dudes en ponerte en contacto con nosotros.</p>
                        <p>Atentamente,</p>
                        <p><strong>El equipo de soporte de Directoriobo.com</strong></p>
                    ";
                    $mail->send();

                    // Redirigir a la página de confirmación
                    $_SESSION['success'] = "Su solicitud de registro está siendo procesada.";
                    header("Location: ValidarDeposito.php");
                    exit();
                } catch (PDOException $e) {
                    $pdo->rollBack();
                    $_SESSION['error'] = "Error al procesar la solicitud: " . $e->getMessage();
                    header("Location: PagoQR.php");
                    exit();
                }
            } else {
                $_SESSION['error'] = "Error al subir el archivo. Por favor, inténtelo de nuevo.";
            }
        } else {
            $_SESSION['error'] = "Tipo de archivo no permitido. Por favor, suba un archivo JPG, JPEG, PNG o PDF.";
        }
    } else {
        $_SESSION['error'] = "Debe subir un comprobante de pago válido.";
    }
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago del Plan</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center">Completa tu Pago</h1>

        <!-- Mensaje de error -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="card mx-auto mt-4 shadow" style="max-width: 100%; width: 500px;">
            <div class="card-body">
                <h4 class="card-title text-center">Plan: <?= htmlspecialchars($plan_nombre) ?></h4>
                <p class="text-center"><strong>Costo:</strong> $<?= number_format($plan_costo, 2) ?></p>
                <p class="text-center">Escanea el siguiente código QR para realizar tu pago:</p>

                <!-- Código QR -->
                <div class="text-center mb-3">
                    <img src="images/PagoQR.jpeg" alt="Código QR" class="img-fluid rounded" style="max-width: 200px;">
                </div>

                <!-- Formulario -->
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="comprobante" class="form-label">Sube tu comprobante de pago:</label>
                        <input type="file" name="comprobante" id="comprobante" class="form-control" accept=".jpg, .jpeg, .png, .pdf" required>
                        <div class="form-text">Formatos permitidos: JPG, JPEG, PNG, PDF</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Completar Pago</button>
                </form>
            </div>
        </div>
    </div>


    <script src="js/bootstrap.bundle.min.js"></script>

    <script src="js/bootstrap.min.js"></script>
</body>

</html>