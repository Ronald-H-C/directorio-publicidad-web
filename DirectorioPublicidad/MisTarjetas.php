<?php
session_start();
include('Conexion.php'); // Archivo de conexión a la base de datos

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    header("Location: IniciarSesion.php");
    exit();
}

// Obtener el ID del usuario autenticado
$usuario_id = $_SESSION['user_id'];

try {
    // Consulta para obtener las tarjetas digitales en orden ascendente
    $sql = "SELECT 
                id, 
                nombre_completo, 
                cargo, 
                descripcion, 
                fecha_publicacion
            FROM tarjetas_digitales 
            WHERE usuario_id = :usuario_id 
            ORDER BY fecha_publicacion DESC"; // Orden ascendente

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
    $stmt->execute();

    // Obtener los resultados
    $tarjetas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Invertir el orden del arreglo
    $tarjetas = array_reverse($tarjetas);
} catch (PDOException $e) {
    die("Error al obtener las tarjetas digitales: " . $e->getMessage());
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mis Tarjetas Digitales</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/vegas.min.css" rel="stylesheet">
    <link href="css/tooplate-barista.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background-image: url('images/Fondo_navideño2.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            /* Esto asegura que la imagen permanezca fija en su lugar al hacer scroll */
            background-position: center;
            font-family: Arial, sans-serif;
        }


        .container {
            background-color: rgba(255, 0, 0, 0.8);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        h1 {
            color: #fff;
        }

        .table {
            background-color: rgba(255, 255, 255, 0.9);
            color: #000;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .table .btn {
            color: #fff;
        }

        .btn-warning {
            background-color: #f0ad4e;
            border-color: #f0ad4e;
        }

        .btn-warning:hover {
            background-color: #ec971f;
            border-color: #ec971f;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center">Mis Tarjetas Digitales</h1>
        <a href="index.php" class="btn btn-primary mb-3">
            <i class="bi bi-house"></i> Volver a la Página Principal
        </a>

        <?php if (count($tarjetas) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Nro</th>
                            <th>Nombre Completo</th>
                            <th>Cargo</th>
                            <th>Descripción</th>
                            <th>Fecha de Publicación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $contador = 1; ?>
                        <?php foreach ($tarjetas as $tarjeta): ?>
                            <tr>
                                <td><?= $contador++; ?></td>
                                <td><?= htmlspecialchars($tarjeta['nombre_completo']); ?></td>
                                <td><?= htmlspecialchars($tarjeta['cargo']); ?></td>
                                <td><?= htmlspecialchars($tarjeta['descripcion']); ?></td>
                                <td><?= htmlspecialchars($tarjeta['fecha_publicacion']); ?></td>
                                <td>
                                    <a href="TarjetaVisualizacion.php?id=<?= $tarjeta['id']; ?>&user_id=<?= $_SESSION['user_id']; ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-eye"></i> Visualizar Página
                                    </a>
                                    <a href="EdicionTarjeta.php?id=<?= $tarjeta['id']; ?>&user_id=<?= $_SESSION['user_id']; ?>" class="btn btn-primary btn-sm">
                                        <i class="bi bi-pencil"></i> Editar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>
            <p class="text-white">No tienes servicios publicados aún.</p>
        <?php endif; ?>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>