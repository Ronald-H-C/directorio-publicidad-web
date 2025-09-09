<?php
include('MisServiciosLogic.php');
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Directorio BO</title>

    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200;0,400;0,600;0,700;1,200;1,700&display=swap" rel="stylesheet">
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
    <main>

        <!-- Main Content -->
        <div class="container mt-5">
            <h1 class="text-center">Mis Servicios</h1>
            <a href="index.php" class="btn btn-primary mb-3">
                <i class="bi bi-house"></i> Volver a la Página Principal
            </a>

            <?php if (count($servicios) > 0): ?>
                <?php
                // Invertir el orden del arreglo de servicios
                $servicios = array_reverse($servicios);
                ?>
                <!-- Tabla responsiva -->
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Nro</th>
                                <th>Título</th>
                                <th>Categoría</th>
                                <th>Descripción</th>
                                <th>Fecha de Publicación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $contador = 1; // Inicializar el contador desde 1 
                            ?>
                            <?php foreach ($servicios as $servicio): ?>
                                <tr>
                                    <td><?= $contador++; ?></td>
                                    <td><?= htmlspecialchars($servicio['titulo']); ?></td>
                                    <td><?= htmlspecialchars($servicio['categoria']); ?></td>
                                    <!-- Descripción truncada con tooltip -->
                                    <td>
                                        <span class="d-block text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($servicio['descripcion']); ?>">
                                            <?= htmlspecialchars($servicio['descripcion']); ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($servicio['fecha_publicacion']); ?></td>
                                    <td>
                                        <a href="PaginaVisualizacion.php?id=<?= $servicio['id']; ?>&user_id=<?= $_SESSION['user_id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="bi bi-eye"></i> Visualizar Página
                                        </a>
                                        <a href="EdicionServicio.php?id=<?= $servicio['id']; ?>&user_id=<?= $_SESSION['user_id']; ?>" class="btn btn-primary btn-sm">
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
    </main>

    <!-- JavaScript Files -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>