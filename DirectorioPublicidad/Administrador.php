<?php
session_start();

// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrador</title>
    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <!-- FontAwesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Fondo con degradado suave */
        body {
            background: linear-gradient(135deg, #501823, #ff0a0a);
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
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

        /* Encabezado principal */
        h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.4);
        }

        p {
            font-size: 1.2rem;
        }

        /* Tarjetas modernas */
        .card {
            background: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4);
        }

        .card-header {
            background: linear-gradient(135deg, rgb(167, 4, 36), #ff0a0a);
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 15px 15px 0 0;
            text-align: center;
        }

        .card-body {
            text-align: center;
            padding: 25px;
            color: #333;
        }

        .btn {
            font-weight: bold;
            transition: all 0.3s ease;
            border-radius: 8px;
        }

        .btn i {
            margin-right: 10px;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .btn-success {
            background-color: #27ae60;
            border: none;
        }

        .btn-warning {
            background-color: #f39c12;
            border: none;
        }

        .btn-danger {
            background-color: #e74c3c;
            border: none;
        }

        /* Responsividad */
        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }

            .col-md-4 {
                margin-bottom: 20px;
            }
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

    <!-- Contenido principal -->
    <div class="container mt-4 mb-3">
        <h1 class="text-center">¡Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?>!</h1>
        <p class="text-center">Selecciona una sección para administrar:</p>

        <div class="row justify-content-center">
            <!-- Gestionar Usuarios -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-users"></i> Gestionar Usuarios</div>
                    <div class="card-body">
                        <p>Administra los usuarios registrados.</p>
                        <a href="GestionarUsuarios.php" class="btn btn-success">
                            <i class="fas fa-arrow-right"></i> Ir
                        </a>
                    </div>
                </div>
            </div>

            <!-- Gestionar Servicios -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-briefcase"></i> Gestionar Servicios</div>
                    <div class="card-body">
                        <p>Gestiona los servicios publicados.</p>
                        <a href="GestionarPublicidades.php" class="btn btn-warning">
                            <i class="fas fa-arrow-right"></i> Ir
                        </a>
                    </div>
                </div>
            </div>

            <!-- Gestionar Planes -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-tasks"></i> Gestionar Planes</div>
                    <div class="card-body">
                        <p>Configura y administra planes.</p>
                        <a href="GestionarPlanes.php" class="btn btn-danger">
                            <i class="fas fa-arrow-right"></i> Ir
                        </a>
                    </div>
                </div>
            </div>

            <!-- Gestionar Comprobantes -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-receipt"></i> Gestionar <br>Comprobantes </div>
                    <div class="card-body">
                        <p>Administra los comprobantes recibidos.</p>
                        <a href="GestionarComprobantesPago.php" class="btn btn-success">
                            <i class="fas fa-arrow-right"></i> Ir
                        </a>
                    </div>
                </div>
            </div>
            <!-- Gestionar Cambios de plan solicitado -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-receipt"></i> Gestionar <br>Comprobantes de Cambios de Plan</div>
                    <div class="card-body">
                        <p>Administra los comprobantes recibidos.</p>
                        <a href="GestionarComprobantesPagoCambiosPlan.php" class="btn btn-warning">
                            <i class="fas fa-arrow-right"></i> Ir
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-receipt"></i> Gestionar <br>los Mensajes de contacto</div>
                    <div class="card-body">
                        <p>Administra los mensajes recibidos</p>
                        <a href="GestionarMensajes.php" class="btn btn-warning">
                            <i class="fas fa-arrow-right"></i> Ir
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>