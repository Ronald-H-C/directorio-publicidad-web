<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'Conexion.php'; // Conexión a la base de datos
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    header("Location: IniciarSesión.php");
    exit();
}

// Verificar si se seleccionó un plan
if (!isset($_SESSION['nuevo_plan_id'])) {
    $_SESSION['error'] = "No se seleccionó ningún plan.";
    header("Location: RenovacionPlan.php");
    exit();
}

$userId = $_SESSION['user_id'];
$nuevoPlanId = $_SESSION['nuevo_plan_id'];

try {
    // Obtener información del nuevo plan
    $sql = "SELECT nombre, costo FROM planes WHERE id = :nuevo_plan_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nuevo_plan_id' => $nuevoPlanId]);
    $plan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$plan) {
        $_SESSION['error'] = "El plan seleccionado no existe.";
        header("Location: RenovacionPlan.php");
        exit();
    }

    $planNombre = $plan['nombre'];
    $planCosto = $plan['costo'];

    // Directorio de comprobantes
    $directorio_comprobantes = "uploads/comprobantes/";
    if (!is_dir($directorio_comprobantes)) {
        mkdir($directorio_comprobantes, 0755, true);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_FILES['comprobante']) || $_FILES['comprobante']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Error al subir el comprobante.";
            header("Location: PagoCambioPlan.php");
            exit();
        }

        // Procesar archivo
        $fileTmpPath = $_FILES['comprobante']['tmp_name'];
        $fileName = $_FILES['comprobante']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

        if (in_array($fileExtension, $allowedfileExtensions)) {
            $nombreArchivo = $directorio_comprobantes . time() . "_" . basename($fileName);

            if (move_uploaded_file($fileTmpPath, $nombreArchivo)) {
                // Registrar solicitud
                $sql = "INSERT INTO solicitudes_cambio_plan (usuario_id, plan_id, comprobante) 
                        VALUES (:user_id, :plan_id, :comprobante)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'user_id' => $userId,
                    'plan_id' => $nuevoPlanId,
                    'comprobante' => $nombreArchivo
                ]);

                // Actualizar estado del usuario
                $sql = "UPDATE usuarios SET estado = 'pendiente' WHERE id = :user_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['user_id' => $userId]);

                // Configuración del correo
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'smtp-ronald.alwaysdata.net';
                $mail->SMTPAuth = true;
                $mail->Username = 'ronald@alwaysdata.net';
                $mail->Password = 'sebastian123$$$';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                // Obtener datos del usuario
                $sql = "SELECT nombre_completo, nombre_usuario, email, numero_contacto FROM usuarios WHERE id = :user_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['user_id' => $userId]);
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                $nombreCompleto = $usuario['nombre_completo'];
                $nombreUsuario = $usuario['nombre_usuario'];
                $emailUsuario = $usuario['email'];
                $numeroContacto = $usuario['numero_contacto'];

                // Notificación al administrador
                $mail->setFrom('ronald@alwaysdata.net', 'Directoriobo.com');
                $mail->addAddress('ericktamayo222@gmail.com'); // Correo del administrador
                $mail->isHTML(true);
                $mail->Subject = "Nuevo registro de pago: $nombreCompleto";
                $mail->Body = "
                    <h1>Nuevo registro de pago</h1>
                    <p>Un usuario ha completado el pago para el plan <strong>$planNombre</strong> ($planCosto USD).</p>
                    <p><strong>Detalles del usuario:</strong></p>
                    <ul>
                        <li><strong>Nombre:</strong> $nombreCompleto</li>
                        <li><strong>Usuario:</strong> $nombreUsuario</li>
                        <li><strong>Email:</strong> $emailUsuario</li>
                        <li><strong>Teléfono:</strong> $numeroContacto</li>
                        <li><strong>Comprobante:</strong> <a href='$nombreArchivo'>Ver comprobante</a></li>
                    </ul>
                ";
                $mail->send();

                // Notificación al usuario
                $mail->clearAddresses();
                $mail->addAddress($emailUsuario); // Correo del usuario
                $mail->Subject = "Solicitud recibida: $nombreCompleto";
                $mail->Body = "
                    <h1>Registro Recibido</h1>
                    <p>Hola $nombreCompleto,</p>
                    <p>Hemos recibido tu solicitud para el plan <strong>$planNombre</strong>. Procesaremos tu solicitud y te notificaremos en breve.</p>
                    <p>Gracias por elegirnos.</p>
                ";
                $mail->send();

                $_SESSION['success'] = "Comprobante enviado. Estamos procesando tu solicitud.";
                header("Location: RenovacionPlan.php");
                exit();
            } else {
                $_SESSION['error'] = "No se pudo guardar el comprobante.";
            }
        } else {
            $_SESSION['error'] = "El archivo debe ser una imagen o PDF válido.";
        }
        header("Location: PagoCambioPlan.php");
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Ocurrió un error al procesar la solicitud.";
    error_log("Error: " . $e->getMessage());
    header("Location: PagoCambioPlan.php");
    exit();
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
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background-image: url('images/Fondo_navideño2.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            /* Esto asegura que la imagen permanezca fija en su lugar al hacer scroll */
            background-position: center;
            font-family: Arial, sans-serif;
        }

        .card {
            background: linear-gradient(145deg, rgb(134, 1, 28), #ff0a0a);
            color: #fff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: rgba(0, 0, 0, 0.5);
            font-weight: bold;
            text-align: center;
        }

        .btn-primary {
            background-color: rgb(25, 165, 230);

            border: none;
        }

        .btn-primary:hover {
            background-color: rgb(255, 34, 34);

        }

        .alert {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container mt-5 mb-5">
        <h1 class="text-center text-white">Confirmación de Cambio de Plan</h1>

        <!-- Mensajes de error o éxito -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="card mx-auto mt-4 shadow" style="max-width: 500px;">
            <div class="card-body">
                <h4 class="card-title text-center">Plan: <?= htmlspecialchars($planNombre) ?></h4>
                <p class="text-center"><strong>Costo:</strong> $<?= number_format($planCosto, 2) ?></p>
                <p class="text-center">Escanea el siguiente código QR para realizar tu pago:</p>

                <!-- Código QR -->
                <div class="text-center mb-3">
                    <img src="images/PagoQR.jpeg" alt="Código QR" class="img-fluid rounded" style="max-width: 200px;">
                </div>

                <!-- Formulario -->
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="comprobante" class="form-label">
                            <i class="bi bi-upload"></i> Sube tu comprobante de pago:
                        </label>
                        <input type="file" name="comprobante" id="comprobante" class="form-control" accept=".jpg, .jpeg, .png, .pdf" required>
                        <div class="form-text">Formatos permitidos: JPG, JPEG, PNG, PDF</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Completar Pago
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>

    <script src="js/bootstrap.min.js"></script>
</body>

</html>