<?php
session_start();
// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}
require_once 'Conexion.php'; // Incluimos la conexión a la base de datos

// Obtener el id del comprobante de la URL
$id = $_GET['id'] ?? null;

if ($id) {
    // Obtener los datos del comprobante
    $query = "SELECT * FROM comprobantes_pagos WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':id' => $id]);
    $comprobante = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$comprobante) {
        echo "Comprobante no encontrado.";
        exit();
    }
}

// Manejar la actualización del estado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_estado'])) {
    $estado = $_POST['estado'];
    $observaciones = $_POST['observaciones'] ?? null;

    // Actualizar el estado y las observaciones
    $query = "UPDATE comprobantes_pagos SET estado = :estado, observaciones = :observaciones WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':estado' => $estado,
        ':observaciones' => $observaciones,
        ':id' => $id
    ]);

    // Establecer mensaje de éxito en la sesión
    $_SESSION['mensaje'] = "El estado del comprobante ha sido actualizado con éxito.";

    // Redirigir a la página de gestión de comprobantes
    header('Location: GestionarComprobantesPago.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Comprobante de Pago</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Fondo con degradado mejorado */
        body {
            background: linear-gradient(135deg, #501823, #ff0a0a);
            color: #fff;
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            margin: 0;
            padding-top: 80px;
        }

        /* Barra de navegación extendida */
        .navbar {
            background: rgba(0, 0, 0, 0.85);
            border-bottom: 2px solid #16a085;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 10px 0;
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: bold;
            transition: color 0.3s ease;
            font-size: 1.2rem;
        }

        .navbar-nav .nav-link:hover {
            color: #1abc9c !important;
        }

        /* Título */
        h1 {
            font-size: 2.8rem;
            font-weight: bold;
            text-align: center;
            color: #fff;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
            margin-bottom: 30px;
        }

        /* Tarjetas (cards) */
        .card {
            background-color: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        /* Etiquetas de formulario */
        .form-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            font-size: 1.1rem;
        }

        /* Campos de entrada (inputs) */
        .form-control {
            border-radius: 10px;
            padding: 12px;
            font-size: 1rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 12px rgba(255, 74, 74, 0.5);
            border-color: #ff4e50;
        }

        /* Botones personalizados */
        .btn-custom {
            background: linear-gradient(to right, #ff4e50, #ff6a6a);
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 10px;
            padding: 12px 25px;
            transition: background 0.3s ease, transform 0.2s ease;
            font-size: 1rem;
        }

        .btn-custom:hover {
            background: linear-gradient(to right, #ff6a6a, #ff4e50);
            transform: scale(1.1);
            color: white;
        }

        /* Botón principal */
        .btn-primary {
            background-color: #16a085;
            border: none;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 10px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-size: 1rem;
        }

        .btn-primary:hover {
            background-color: #1abc9c;
            transform: scale(1.1);
        }

        /* Botón principal */
        .btn-primary {
            background-color: #16a085;
            border: none;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 10px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-size: 1rem;
        }

        .btn-primary:hover {
            background-color: #1abc9c;
            transform: scale(1.1);
        }

        /* Botón secundario */
        .btn-secondary {
            background-color: #6c757d;
            color: white;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 10px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-size: 1rem;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: scale(1.1);
        }

        /* Contenedor */
        .container {
            max-width: 900px;
            width: 100%;
            margin-top: 40px;
        }

        /* Animación suave para transiciones */
        * {
            transition: all 0.3s ease-in-out;
        }

        /* Espaciado del formulario */
        .form-select {
            border-radius: 10px;
            padding: 12px;
        }

        .form-select:focus {
            border-color: #ff4e50;
            box-shadow: 0 0 12px rgba(255, 74, 74, 0.5);
        }
    </style>
</head>

<body>
    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="Administrador.php"><i class="fas fa-tools"></i> Panel de Administración</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="cerrar_sesion.php">
                        <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Actualizar Estado del Comprobante de Pago</h1>
        <div class="card mt-4 m-5">
            <form method="POST" action="EditarComprobantePago.php?id=<?php echo $id; ?>" class="mt-4">
                <input type="hidden" name="id" value="<?php echo $comprobante['id']; ?>">

                <div class="mb-3">
                    <label for="estado" class="form-label">Estado:</label>
                    <select name="estado" id="estado" class="form-select" required>
                        <option value="pendiente" <?php echo $comprobante['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="aprobado" <?php echo $comprobante['estado'] === 'aprobado' ? 'selected' : ''; ?>>Aprobado</option>
                        <option value="rechazado" <?php echo $comprobante['estado'] === 'rechazado' ? 'selected' : ''; ?>>Rechazado</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="observaciones" class="form-label">Observaciones:</label>
                    <textarea name="observaciones" id="observaciones" class="form-control"><?php echo htmlspecialchars($comprobante['observaciones']); ?></textarea>
                </div>

                <button type="submit" name="actualizar_estado" class="btn btn-primary w-100">Guardar Cambios</button>
                <a href="GestionarComprobantesPago.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>

            </form>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>