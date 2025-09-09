<?php
session_start();
include('Conexion.php');

// Verificar que el usuario sea un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}

try {
    // Consultar usuarios deshabilitados
    $sql = "SELECT id, nombre_completo, nombre_usuario, email, numero_contacto, rol, estado, fecha_registro FROM usuarios WHERE estado = 'inactivo'";
    $stmt = $pdo->query($sql);
    $usuariosDeshabilitados = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al consultar los usuarios deshabilitados: " . $e->getMessage());
}

?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuarios Deshabilitados</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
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
        <h1 class="text-center">Usuarios Deshabilitados</h1>

        <!-- Mostrar mensaje si existe -->
        <?php if (isset($_GET['mensaje'])): ?>
            <div class="alert alert-<?php echo $_GET['mensaje'] === 'usuario_habilitado' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <?php
                switch ($_GET['mensaje']) {
                    case 'usuario_habilitado':
                        echo 'Usuario habilitado con éxito.';
                        break;
                    case 'error_habilitar':
                        echo 'Error al habilitar el usuario.';
                        break;
                }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <a href="GestionarUsuarios.php" class="btn btn-primary mb-3">
            <i class="bi bi-arrow-left"></i> Volver a Gestionar Usuarios
        </a>

        <div class="card mb-5">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Nro</th>
                            <th>Nombre Completo</th>
                            <th>Nombre de Usuario</th>
                            <th>Email</th>
                            <th>Número de Contacto</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Fecha de Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1;
                        foreach ($usuariosDeshabilitados as $usuario):
                        ?>
                            <tr>
                                <td><?php echo $contador++; ?></td>
                                <td><?php echo htmlspecialchars($usuario['nombre_completo']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['nombre_usuario']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['numero_contacto']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['rol']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['estado']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['fecha_registro']); ?></td>
                                <td>
                                    <a href="HabilitarUsuario.php?id=<?php echo $usuario['id']; ?>"
                                        class="btn btn-success btn-sm"
                                        onclick="return confirm('¿Estás seguro de que deseas habilitar este usuario?')">Habilitar</a>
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