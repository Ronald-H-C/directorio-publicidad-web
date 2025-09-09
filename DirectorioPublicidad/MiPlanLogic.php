<?php

require_once 'Conexion.php'; // Verifica que la conexión se establezca correctamente

// Comprobación de que los datos del formulario están en la sesión
if (!isset($_SESSION['nombre_completo'], $_SESSION['nombre_usuario'], $_SESSION['email'], $_SESSION['contrasena'], $_SESSION['numero_contacto'])) {
    header("Location: Registrarse.php"); // Redirigir si no hay datos en la sesión
    exit();
}

// Obtener los datos del formulario almacenados en la sesión
$nombre_completo = $_SESSION['nombre_completo'];
$nombre_usuario = $_SESSION['nombre_usuario'];
$email = $_SESSION['email'];
$contrasena = $_SESSION['contrasena'];
$numero_contacto = $_SESSION['numero_contacto'];

// Verificar que la conexión a la base de datos esté establecida
if (!$pdo) {
    die("Error de conexión a la base de datos.");
}

// Obtener planes desde la base de datos
try {
    $sql = "SELECT id, nombre, descripcion, costo, duracion FROM planes ORDER BY costo ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $planes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los planes: " . $e->getMessage());
}

// Procesar selección del plan y registro del usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_id = filter_input(INPUT_POST, 'plan_id', FILTER_VALIDATE_INT);

    if (!$plan_id) {
        $_SESSION['error'] = "Seleccione un plan válido.";
        header("Location: Registrarse.php");
        exit();
    } else {
        try {
            // Obtener detalles del plan seleccionado
            $sqlPlan = "SELECT * FROM planes WHERE id = :plan_id";
            $stmtPlan = $pdo->prepare($sqlPlan);
            $stmtPlan->execute(['plan_id' => $plan_id]);
            $plan = $stmtPlan->fetch(PDO::FETCH_ASSOC);

            if (!$plan) {
                $_SESSION['error'] = "El plan seleccionado no existe.";
                header("Location: Registrarse.php");
                exit();
            }

            // Verificar si el plan es gratuito o pago
            if ($plan['costo'] == 0) {
                // Registro directo para planes gratuitos
                $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

                $pdo->beginTransaction();

                // Insertar usuario en la tabla `usuarios`
                $sqlUsuario = "INSERT INTO usuarios 
                (nombre_completo, nombre_usuario, email, contrasena, numero_contacto, rol, estado, fecha_registro, plan_id, fecha_vencimiento) 
                VALUES 
                (:nombre_completo, :nombre_usuario, :email, :contrasena, :numero_contacto, :rol, :estado, NOW(), :plan_id, 
                DATE_ADD(NOW(), INTERVAL :duracion DAY))";

                $stmtUsuario = $pdo->prepare($sqlUsuario);
                $stmtUsuario->execute([
                    'nombre_completo' => $nombre_completo,
                    'nombre_usuario' => $nombre_usuario,
                    'email' => $email,
                    'contrasena' => $hashed_password,
                    'numero_contacto' => $numero_contacto,
                    'rol' => 'usuario',
                    'estado' => 'activo',
                    'plan_id' => $plan_id,
                    'duracion' => $plan['duracion']
                ]);

                $usuario_id = $pdo->lastInsertId();

                // Insertar historial de planes
                $sqlHistorial = "INSERT INTO historial_planes 
                (usuario_id, plan_id, fecha_inicio, fecha_fin) 
                VALUES 
                (:usuario_id, :plan_id, NOW(), DATE_ADD(NOW(), INTERVAL :duracion DAY))";

                $stmtHistorial = $pdo->prepare($sqlHistorial);
                $stmtHistorial->execute([
                    'usuario_id' => $usuario_id,
                    'plan_id' => $plan_id,
                    'duracion' => $plan['duracion']
                ]);

                $pdo->commit();

                $_SESSION['success'] = "Registro exitoso con el plan gratuito.";
                header("Location: Registrarse.php");
                exit();
            } else {
                // Redirigir a sistema de pago para planes pagos
                $_SESSION['plan_id'] = $plan_id;
                $_SESSION['plan_nombre'] = $plan['nombre'];
                $_SESSION['plan_costo'] = $plan['costo'];
                header("Location: PagoQR.php");
                exit();
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['error'] = "Error al procesar la solicitud: " . $e->getMessage();
            header("Location: Registrarse.php");
            exit();
        }
    }
}
