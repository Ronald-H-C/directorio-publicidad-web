<?php
session_start();
// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}
require_once 'Conexion.php'; // Incluimos la conexión a la base de datos

// Obtener todos los comprobantes con datos relacionados
$query = "
    SELECT 
        cp.id, 
        u.nombre_completo AS usuario, 
        p.nombre AS plan, 
        cp.imagen_comprobante, 
        cp.fecha_envio, 
        cp.estado, 
        cp.observaciones
    FROM comprobantes_pagos cp
    INNER JOIN usuarios u ON cp.usuario_id = u.id
    INNER JOIN planes p ON cp.plan_id = p.id
    ORDER BY cp.fecha_envio DESC
";
$comprobantes = $pdo->query($query);

// Mostrar mensaje de sesión si está disponible
$mensaje_exito = null;

if (isset($_SESSION['mensaje'])) {
    $mensaje_exito = $_SESSION['mensaje'];

    unset($_SESSION['mensaje']); // Eliminamos el mensaje de la sesión después de mostrarlo
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Comprobantes de Pago</title>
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
        <h1 class="text-center">Gestionar Comprobantes de Pago</h1>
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
        <p>Aquí puedes ver y gestionar todos los comprobantes de pago registrados en el sistema.</p>

        <!-- Tabla para listar comprobantes -->
        <div class="card mb-5">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm">

                    <thead>
                        <tr>
                            <th>Nro</th>
                            <th>Usuario</th>
                            <th>Plan</th>
                            <th>Imagen Comprobante</th>
                            <th>Fecha de Envío</th>
                            <th>Estado</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1; // Variable para la numeración
                        while ($comprobante = $comprobantes->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $contador++; ?></td> <!-- Usamos la variable contador -->
                                <td><?php echo htmlspecialchars($comprobante['usuario']); ?></td>
                                <td><?php echo htmlspecialchars($comprobante['plan']); ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($comprobante['imagen_comprobante']); ?>" target="_blank">
                                        Ver Imagen
                                    </a>
                                </td>
                                <td><?php echo $comprobante['fecha_envio']; ?></td>
                                <td><?php echo ucfirst($comprobante['estado']); ?></td>
                                <td><?php echo htmlspecialchars($comprobante['observaciones'] ?? 'Sin observaciones'); ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm" onclick="window.location.href='EditarComprobantePago.php?id=<?php echo $comprobante['id']; ?>'">
                                        Actualizar Estado
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function editarComprobante(comprobante) {
            document.getElementById('id').value = comprobante.id;
            document.getElementById('estado').value = comprobante.estado;
            document.getElementById('observaciones').value = comprobante.observaciones || '';
        }
    </script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>