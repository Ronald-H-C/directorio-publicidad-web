<?php
session_start();

// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}

include('Conexion.php');

// Obtiene la lista de publicidades
try {
    $sql = "SELECT 
                p.id, 
                p.titulo, 
                p.descripcion, 
                p.imagen_logotipo, 
                p.estado, 
                p.es_destacado, 
                p.fecha_publicacion, 
                c.nombre AS categoria, 
                u.nombre_completo AS usuario 
            FROM publicidades p
            JOIN categorias c ON p.categoria_id = c.id
            JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.estado=1";
    $stmt = $pdo->query($sql);
    $publicidades = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener las publicidades: " . $e->getMessage());
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestionar Publicidades</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Fondo con degradado rojo */
        body {
            background: linear-gradient(135deg, #501823, #ff0a0a);
            color: #fff;
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
        }

        h1 {
            margin-top: 20px;
            font-size: 2.5rem;
            font-weight: bold;
        }

        .navbar {
            margin-bottom: 20px;
        }

        .navbar-brand {
            font-size: 1.3rem;
            font-weight: bold;
            color: #501823;
        }

        .navbar-nav .dropdown-item {
            color: #501823;
            font-weight: bold;
        }

        .navbar-nav .dropdown-item:hover {
            color: #ff0a0a;
            background-color: transparent;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 10px;
            padding: 20px;
        }

        .btn-custom {
            background: linear-gradient(to right, #ff4e50, #ff6a6a);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }

        .btn-custom:hover {
            background: linear-gradient(to right, #ff6a6a, #ff4e50);
            color: white;
        }

        .table {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            color: #333;
        }

        .table th,
        .table td {
            vertical-align: middle;
            text-align: center;
            padding: 12px;
        }

        .table th {
            background-color: #ff0a0a;
            color: white;
            font-size: 1.1rem;
        }

        .table td {
            background-color: rgba(255, 255, 255, 0.9);
        }

        .table tbody tr:hover {
            background-color: #ff6a6a;
        }

        .btn-warning {
            background-color: #ffcc00;
            color: #fff;
        }

        .btn-warning:hover {
            background-color: #ffb300;
            color: #fff;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
            color: white;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            color: white;
        }

        .container {
            max-width: 1200px;
        }

        /* Barra de navegación */
        .navbar {
            background: rgba(0, 0, 0, 0.7);
            border-bottom: 2px solid #16a085;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.4);
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: bold;
            transition: color 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #1abc9c !important;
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

    <div class="container mt-4">
        <h1 class="text-center">Gestionar Servicios</h1>
        <?php if (isset($_GET['mensaje'])): ?>
            <div class="alert alert-<?php echo in_array($_GET['mensaje'], ['servicio_deshabilitado', 'servicio_habilitado']) ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <?php
                switch ($_GET['mensaje']) {
                    case 'servicio_deshabilitado':
                        echo 'Servicio deshabilitado con éxito.';
                        break;
                    case 'servicio_habilitado':
                        echo 'Servicio habilitado con éxito.';
                        break;
                    case 'error_deshabilitar':
                        echo 'Error al deshabilitar el servicio.';
                        break;
                    case 'error_habilitar':
                        echo 'Error al habilitar el servicio.';
                        break;
                }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between mt-4">
            <a href="Administrador.php" class="btn btn-primary mb-3">
                <i class="bi bi-house"></i> Volver a la Página Principal
            </a>
            <!-- Me ayudar a crear una tabla para ver los ServiciosDeshabilitados similar  -->
            <!-- en en cual donde haya la comunla  Acciones y yo pueda ver un boton para habilitarlos  -->
            <!-- cuando presione el boto para habilitarlos se cambie su estado a activo(1) eso se puede hacer-->
            <a href="ServiciosDeshabilitados.php" class="btn btn-primary mb-3">
                <i class="bi bi-person-dash"></i> Ver Servicios Deshabilitados
            </a>
        </div>
        <a href="AgregarServicioAdministrador.php" class="btn btn-success mb-3">Agregar nuevo servicio</a>
        <p>Aquí puedes ver y gestionar todas las publicidades registradas en el sistema.</p>
        <div class="card mb-5">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nro</th>
                            <th>Título</th>
                            <th>Categoría</th>
                            <th>Usuario</th>
                            <th>Estado</th>
                            <th>Destacado</th>
                            <th>Fecha de Publicación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1; // Inicializar contador para la numeración
                        foreach ($publicidades as $publicidad):
                        ?>
                            <tr>
                                <td><?php echo $contador++; ?></td>
                                <td><?php echo htmlspecialchars($publicidad['titulo']); ?></td>
                                <td><?php echo htmlspecialchars($publicidad['categoria']); ?></td>
                                <td><?php echo htmlspecialchars($publicidad['usuario']); ?></td>
                                <td><?php echo $publicidad['estado'] ? 'Activo' : 'Inactivo'; ?></td>
                                <td><?php echo $publicidad['es_destacado'] ? 'Sí' : 'No'; ?></td>
                                <td><?php echo htmlspecialchars($publicidad['fecha_publicacion']); ?></td>
                                <td>
                                    <a href="EditarPublicidad.php?id=<?php echo $publicidad['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                    <a href="DeshabilitarServicio.php?id=<?php echo $publicidad['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Estás seguro de que deseas deshabilitar este servicio?')">Deshabilitar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>