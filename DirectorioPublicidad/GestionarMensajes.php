<?php
session_start();
// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}
require_once 'Conexion.php'; // Incluimos la conexión a la base de datos

// Mostrar mensaje de éxito si existe
$mensaje_exito = null;
if (isset($_SESSION['mensaje_exito'])) {
    $mensaje_exito = $_SESSION['mensaje_exito'];
    unset($_SESSION['mensaje_exito']); // Eliminamos el mensaje de la sesión después de mostrarlo
}

// Obtener todos los mensajes de contacto
$query = "
    SELECT 
        id, 
        nombre_completo, 
        email, 
        numero_telefono, 
        mensaje, 
        fecha_envio, 
        estado
    FROM mensajes_contacto
    ORDER BY fecha_envio DESC
";
$mensajes = $pdo->query($query);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Mensajes de Contacto</title>
    <!-- Bootstrap CSS -->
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
    <div class="container mt-5">
        <h1 class="text-center">Gestionar Mensajes de Contacto</h1>

        <!-- Mostrar mensaje de éxito -->
        <?php if ($mensaje_exito): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($mensaje_exito); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="mt-4">
            <a href="Administrador.php" class="btn btn-primary mb-3">
                <i class="bi bi-house"></i> Volver a la Página Principal
            </a>
        </div>
        <p>Aquí puedes ver y gestionar todos los mensajes enviados a través del formulario de contacto.</p>

        <!-- Tabla para listar mensajes -->
        <div class="card mb-5">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm">

                    <thead>
                        <tr>
                            <th>Nro</th>
                            <th>Nombre Completo</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Mensaje</th>
                            <th>Fecha de Envío</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1; // Variable para la numeración
                        while ($mensaje = $mensajes->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $contador++; ?></td>
                                <td><?php echo htmlspecialchars($mensaje['nombre_completo']); ?></td>
                                <td><?php echo htmlspecialchars($mensaje['email']); ?></td>
                                <td><?php echo htmlspecialchars($mensaje['numero_telefono']); ?></td>
                                <td><?php echo htmlspecialchars($mensaje['mensaje']); ?></td>
                                <td><?php echo $mensaje['fecha_envio']; ?></td>
                                <td><?php echo ucfirst($mensaje['estado']); ?></td>
                                <td>
                                    <a class="btn btn-warning btn-sm" href="EditarContacto.php?id=<?php echo $mensaje['id']; ?>">
                                        Actualizar Estado
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>