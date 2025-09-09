<?php
session_start();
require_once 'Conexion.php';

if (!isset($_SESSION['user_id'])) {
    die("Acceso no autorizado. Por favor, inicie sesión.");
}

$userId = $_SESSION['user_id'];

try {
    // Obtener el plan actual del usuario
    $sql = "SELECT plan_id, fecha_vencimiento FROM usuarios WHERE id = :userId";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        die("Usuario no encontrado.");
    }

    $planActualId = $usuario['plan_id'];
    $fechaVencimiento = $usuario['fecha_vencimiento'];
    $planActivo = strtotime($fechaVencimiento) > time(); // Verificar si el plan está activo

    // Verificar si el usuario ya usó el plan gratuito
    $sql = "SELECT COUNT(*) FROM historial_planes WHERE usuario_id = :userId AND plan_id = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $gratuitoUsado = $stmt->fetchColumn() > 0;

    // Obtener los planes disponibles
    $sql = "SELECT id, nombre, descripcion, costo, duracion FROM planes ORDER BY costo ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $planes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener datos: " . $e->getMessage());
}

// Procesar la renovación del plan si se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_id = filter_input(INPUT_POST, 'plan_id', FILTER_VALIDATE_INT);

    if (!$plan_id) {
        $_SESSION['error'] = "Seleccione un plan válido para renovar.";
        header("Location: RenovacionPlan.php");
        exit();
    }

    try {
        // Verificar si el usuario intenta seleccionar el plan gratuito nuevamente
        if ($plan_id == 1 && $gratuitoUsado) {
            $_SESSION['error'] = "El plan gratuito solo puede ser seleccionado una vez.";
            header("Location: RenovacionPlan.php");
            exit();
        }

        // Obtener el plan seleccionado para verificar su costo
        $sql = "SELECT costo, duracion FROM planes WHERE id = :plan_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':plan_id', $plan_id, PDO::PARAM_INT);
        $stmt->execute();
        $nuevoPlan = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$nuevoPlan) {
            $_SESSION['error'] = "Plan no encontrado.";
            header("Location: RenovacionPlan.php");
            exit();
        }

        // Redirigir a PagoCambioPlan.php si el plan seleccionado es de pago
        if ($nuevoPlan['costo'] > 0) {
            $_SESSION['nuevo_plan_id'] = $plan_id; // Guardar el plan seleccionado
            header("Location: PagoCambioPlan.php");
            exit();
        }

        // Si es gratuito o no requiere pago, proceder con la renovación
        $hoy = date('Y-m-d');
        $fechaInicio = $planActivo ? $fechaVencimiento : $hoy;
        $nuevaFechaVencimiento = date('Y-m-d', strtotime($fechaInicio . " +{$nuevoPlan['duracion']} days"));

        // Actualizar el plan del usuario
        $sql = "UPDATE usuarios SET plan_id = :plan_id, fecha_vencimiento = :fecha_vencimiento WHERE id = :userId";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':plan_id', $plan_id, PDO::PARAM_INT);
        $stmt->bindParam(':fecha_vencimiento', $nuevaFechaVencimiento, PDO::PARAM_STR);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();


        // Redirigir al usuario con un mensaje de éxito
        $_SESSION['success'] = "Plan renovado exitosamente.";
        header("Location: RenovacionPlan.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al renovar el plan: " . $e->getMessage();
        header("Location: RenovacionPlan.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renovación de Plan</title>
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

        .plan-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .plan-card {
            width: 300px;
            border-radius: 12px;
            background: rgba(255, 10, 10, 0.7);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2), 0 4px 30px rgba(255, 255, 255, 0.3);
            text-align: center;
            color: #fff;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .plan-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(255, 255, 255, 0.4);
        }

        .badge-activo {
            background-color: #28a745;
            padding: 5px 10px;
            border-radius: 10px;
        }

        .badge-expirado {
            background-color: #dc3545;
            padding: 5px 10px;
            border-radius: 10px;
        }

        .btn-primary {
            background-color: #6c63ff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #5548c8;
        }
    </style>
</head>

<body>
    <div class="container mt-5">

        <h1 class="text-center text-white mb-4">Selecciona un Plan</h1>
        <a href="index.php" class="btn btn-primary mb-3">
            <i class="bi bi-house"></i> Volver a la Página Principal
        </a>
        <!-- Mensajes de error y éxito -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success text-center">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <!-- Formulario de selección de plan -->
        <form method="POST" action="RenovacionPlan.php" class="plan-container">
            <?php foreach ($planes as $plan): ?>
                <?php $planEsActivo = ($plan['id'] == $planActualId && $planActivo); ?>
                <div class="card plan-card">
                    <div class="card-body">
                        <div class="plan-header">
                            <!-- Badge para indicar el estado del plan -->
                            <?php if ($planEsActivo): ?>
                                <span class="badge badge-activo">Activo</span>
                            <?php elseif (!$planActivo && $plan['id'] == $planActualId): ?>
                                <span class="badge badge-expirado">Expirado</span>
                            <?php else: ?>
                                <?= $plan['costo'] == 0 ? '<span class="badge bg-success">Gratis</span>' : '<span class="badge bg-primary">Premium</span>' ?>
                            <?php endif; ?>
                        </div>
                        <h3 class="plan-title"><?= htmlspecialchars($plan['nombre']) ?></h3>
                        <p class="plan-description"><?= htmlspecialchars($plan['descripcion']) ?></p>
                        <p><strong>Costo:</strong> <?= $plan['costo'] == 0 ? 'Gratis' : "$" . number_format($plan['costo'], 2) ?></p>
                        <p><strong>Duración:</strong> <?= $plan['duracion'] ?> días</p>

                        <!-- Input de radio para seleccionar el plan -->
                        <?php if (($plan['costo'] > 0 || !$gratuitoUsado) && !$planEsActivo): ?>
                            <input type="radio" name="plan_id" value="<?= $plan['id'] ?>" required>
                            <label for="plan_<?= $plan['id'] ?>">Seleccionar</label>
                        <?php elseif ($planEsActivo): ?>
                            <p class="text-success">Actualmente en uso</p>
                        <?php else: ?>
                            <p class="text-danger">No disponible</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Botón para confirmar selección -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">Confirmar Selección</button>
            </div>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>