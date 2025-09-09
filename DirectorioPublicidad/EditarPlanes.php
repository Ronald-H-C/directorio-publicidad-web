<?php
session_start();
// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}
require_once 'Conexion.php';

// Verificar si se recibió el ID del plan
if (!isset($_GET['id'])) {
    header('Location: GestionarPlanes.php');
    exit();
}

$id = $_GET['id'];

// Obtener los datos del plan
$query = "SELECT * FROM planes WHERE id = :id";
$stmt = $pdo->prepare($query);
$stmt->execute([':id' => $id]);
$plan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$plan) {
    die("El plan con ID $id no existe.");
}

// Manejar la actualización del plan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $costo = $_POST['costo'];
    $duracion = $_POST['duracion'];
    $limite_publicaciones = $_POST['limite_publicaciones'] ?? null;

    $query = "UPDATE planes SET nombre = :nombre, descripcion = :descripcion, costo = :costo, duracion = :duracion, limite_publicaciones = :limite_publicaciones WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':nombre' => $nombre,
        ':descripcion' => $descripcion,
        ':costo' => $costo,
        ':duracion' => $duracion,
        ':limite_publicaciones' => $limite_publicaciones,
        ':id' => $id,
    ]);

    // Almacenar mensaje de éxito en sesión
    $_SESSION['mensaje_exito'] = 'El plan se actualizó correctamente.';

    header('Location: GestionarPlanes.php');
    exit();
}
?>


<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Plan</title>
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
            /* Espacio para la barra de navegación */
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

        /* Botón eliminar (peligroso) */
        .btn-danger {
            background-color: #dc3545;
            color: white;
            border-radius: 10px;
            font-weight: bold;
            padding: 12px 25px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-size: 1rem;
        }

        .btn-danger:hover {
            background-color: #c82333;
            transform: scale(1.1);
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
        <h1>Editar Plan</h1>
        <div class="card mt-4 mb-5">
            <form method="POST" action="EditarPlanes.php?id=<?php echo $id; ?>">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Plan:</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo htmlspecialchars($plan['nombre']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" required><?php echo htmlspecialchars($plan['descripcion']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="costo" class="form-label">Costo:</label>
                    <input type="number" step="0.01" name="costo" id="costo" class="form-control" value="<?php echo $plan['costo']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="duracion" class="form-label">Duración (en días):</label>
                    <input type="number" name="duracion" id="duracion" class="form-control" value="<?php echo $plan['duracion']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="limite_publicaciones" class="form-label">Límite de Publicaciones (opcional):</label>
                    <input type="number" name="limite_publicaciones" id="limite_publicaciones" class="form-control" value="<?php echo $plan['limite_publicaciones']; ?>">
                </div>
                <button type="submit" class="btn btn-primary w-100">Guardar Cambios</button>
                <a href="GestionarPlanes.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
            </form>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>