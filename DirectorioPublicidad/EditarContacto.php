<?php
session_start();
// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}
require_once 'Conexion.php'; // Incluimos la conexión a la base de datos


// Verificar si se recibió un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: GestionarMensajes.php');
    exit;
}

$id = intval($_GET['id']);

// Obtener el mensaje específico
$query = "SELECT id, nombre_completo, estado FROM mensajes_contacto WHERE id = :id";
$stmt = $pdo->prepare($query);
$stmt->execute(['id' => $id]);
$mensaje = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mensaje) {
    header('Location: GestionarMensajes.php');
    exit;
}

// Procesar la actualización si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevoEstado = $_POST['estado'];

    // Actualizar el estado en la base de datos
    $updateQuery = "UPDATE mensajes_contacto SET estado = :estado WHERE id = :id";
    $updateStmt = $pdo->prepare($updateQuery);
    $updateStmt->execute([
        'estado' => $nuevoEstado,
        'id' => $id,
    ]);

    // Establecer mensaje de éxito en la sesión
    $_SESSION['mensaje_exito'] = "El estado del mensaje fue actualizado con éxito.";

    // Redirigir a la página de gestión
    header('Location: GestionarMensajes.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Mensaje de Contacto</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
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
        <h1 class="text-center">Editar Estado del Mensaje</h1>
        <div class="mt-4">

        </div>
        <form method="POST" class="card p-4">
            <div class="mb-3">
                <label for="nombre" class="form-label text-black">Nombre Completo</label>
                <input type="text" class="form-control" id="nombre" value="<?php echo htmlspecialchars($mensaje['nombre_completo']); ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="estado" class="form-label text-black">Estado</label>
                <select name="estado" id="estado" class="form-select">
                    <option value="pendiente" <?php echo $mensaje['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="recepcionado" <?php echo $mensaje['estado'] === 'recepcionado' ? 'selected' : ''; ?>>Recepcionado</option>
                </select>
            </div>
            <button type="submit" name="actualizar_estado" class="btn btn-primary w-100">Guardar Cambios</button>
            <a href="GestionarMensajes.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>