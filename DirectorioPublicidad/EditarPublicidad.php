<?php
session_start();

// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}

include('Conexion.php');

if (!isset($_GET['id'])) {
    die("ID de la publicidad no proporcionado.");
}

$publicidad_id = $_GET['id'];
$categorias = [];

// Obtén los detalles de la publicidad y las categorías disponibles
try {
    // Consulta ampliada para obtener detalles adicionales
    $sql = "
        SELECT p.*, c.nombre AS categoria, u.nombre_completo AS usuario
        FROM publicidades p
        JOIN categorias c ON p.categoria_id = c.id
        JOIN usuarios u ON p.usuario_id = u.id
        WHERE p.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $publicidad_id]);
    $publicidad = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$publicidad) {
        die("Publicidad no encontrada.");
    }

    // Consulta las categorías
    $categorias_sql = "SELECT id, nombre FROM categorias";
    $categorias_stmt = $pdo->query($categorias_sql);
    $categorias = $categorias_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los datos: " . $e->getMessage());
}

// Actualiza la publicidad si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $categoria_id = $_POST['categoria_id'];
    $estado = $_POST['estado'];
    $es_destacado = isset($_POST['es_destacado']) ? 1 : 0; // Checkbox

    try {
        $sql = "
            UPDATE publicidades 
            SET titulo = :titulo, descripcion = :descripcion, categoria_id = :categoria_id, 
                estado = :estado, es_destacado = :es_destacado
            WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'categoria_id' => $categoria_id,
            'estado' => $estado,
            'es_destacado' => $es_destacado,
            'id' => $publicidad_id
        ]);
        header('Location: GestionarPublicidades.php');
        exit();
    } catch (PDOException $e) {
        die("Error al actualizar la publicidad: " . $e->getMessage());
    }
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Publicidad</title>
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
            justify-content: center;
            align-items: center;
            padding: 20px;
            margin: 0;
            overflow-x: hidden;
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
            font-size: 1.1rem;
        }

        .navbar-nav .nav-link:hover {
            color: #1abc9c !important;
        }

        /* Ajuste del contenido para que no se oculte debajo de la navbar */
        body {
            padding-top: 60px;
            /* Espacio para la barra de navegación */
        }

        /* Título */
        h1 {
            margin-top: 20px;
            font-size: 3rem;
            font-weight: bold;
            text-align: center;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
            letter-spacing: 1px;
        }

        /* Tarjetas (cards) */
        .card {
            background-color: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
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

        /* Etiquetas de formulario */
        .form-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            font-size: 1.2rem;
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

        /* Botones principales */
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

        /* Botones secundarios */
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
            margin-top: 30px;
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
        <h1>Editar Publicidad</h1>
        <div class="card mt-4">
            <form method="POST">
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($publicidad['titulo']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?php echo htmlspecialchars($publicidad['descripcion']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría</label>
                    <select class="form-select" id="categoria_id" name="categoria_id" required>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo $categoria['id']; ?>" <?php echo $categoria['id'] == $publicidad['categoria_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categoria['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select" id="estado" name="estado" required>
                        <option value="1" <?php echo $publicidad['estado'] ? 'selected' : ''; ?>>Activo</option>
                        <option value="0" <?php echo !$publicidad['estado'] ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="es_destacado" class="form-label">¿Es destacado?</label>
                    <select class="form-select" id="es_destacado" name="es_destacado" required>
                        <option value="1" <?php echo $publicidad['es_destacado'] ? 'selected' : ''; ?>>Sí</option>
                        <option value="0" <?php echo !$publicidad['es_destacado'] ? 'selected' : ''; ?>>No</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label"><strong>Detalles adicionales:</strong></label>
                    <ul>
                        <li>ID: <?php echo htmlspecialchars($publicidad['id']); ?></li>
                        <li>Categoría: <?php echo htmlspecialchars($publicidad['categoria']); ?></li>
                        <li>Usuario: <?php echo htmlspecialchars($publicidad['usuario']); ?></li>
                        <li>Fecha de Publicación: <?php echo htmlspecialchars($publicidad['fecha_publicacion']); ?></li>
                    </ul>
                </div>

                <button type="submit" class="btn btn-primary w-100">Guardar cambios</button>
                <a href="GestionarPublicidades.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
            </form>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>