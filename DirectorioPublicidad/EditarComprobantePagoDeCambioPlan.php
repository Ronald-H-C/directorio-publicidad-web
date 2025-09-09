<?php
session_start();
// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}
require_once 'Conexion.php'; // Conexión a la base de datos

// Obtener el id de la solicitud de la URL
$id = $_GET['id'] ?? null;

if ($id) {
    // Obtener los datos de la solicitud de cambio de plan
    $query = "SELECT * FROM solicitudes_cambio_plan WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':id' => $id]);
    $solicitud = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$solicitud) {
        echo "Solicitud no encontrada.";
        exit();
    }
}

// Manejar la actualización del estado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_solicitud'])) {
    $estado_solicitud = $_POST['estado_solicitud'];
    $comentario_respuesta = $_POST['comentario_respuesta'] ?? null;

    // Actualizar el estado de la solicitud
    $query = "UPDATE solicitudes_cambio_plan 
              SET estado_solicitud = :estado_solicitud, comentario_respuesta = :comentario_respuesta, fecha_respuesta = NOW() 
              WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':estado_solicitud' => $estado_solicitud,
        ':comentario_respuesta' => $comentario_respuesta,
        ':id' => $id
    ]);

    // Establecer mensaje de éxito en la sesión
    $_SESSION['mensaje_exito'] = "El estado de la solicitud ha sido actualizado con éxito.";

    // Redirigir a la página de gestión
    header('Location: GestionarComprobantesPagoCambiosPlan.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Estado de Solicitud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <a class="nav-link" href="Cerrar_Sesion.php">
                        <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Actualizar Estado de Solicitud de Cambio de Plan</h1>
        <div class="card mt-4 mb-5">
            <form method="POST" action="EditarComprobantePagoDeCambioPlan.php?id=<?php echo $id; ?>" class="mt-4">
                <input type="hidden" name="id" value="<?php echo $solicitud['id']; ?>">

                <div class="mb-3">
                    <label for="estado_solicitud" class="form-label">Estado:</label>
                    <select name="estado_solicitud" id="estado_solicitud" class="form-select" required>
                        <option value="pendiente" <?php echo $solicitud['estado_solicitud'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="aprobado" <?php echo $solicitud['estado_solicitud'] === 'aprobado' ? 'selected' : ''; ?>>Aprobado</option>
                        <option value="rechazado" <?php echo $solicitud['estado_solicitud'] === 'rechazado' ? 'selected' : ''; ?>>Rechazado</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="comentario_respuesta" class="form-label">Comentario:</label>
                    <textarea name="comentario_respuesta" id="comentario_respuesta" class="form-control"><?php echo htmlspecialchars($solicitud['comentario_respuesta']); ?></textarea>
                </div>

                <button type="submit" name="actualizar_solicitud" class="btn btn-primary w-100">Guardar Cambios</button>
                <a href="GestionarComprobantesPagoCambiosPlan.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>