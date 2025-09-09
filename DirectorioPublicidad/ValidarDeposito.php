<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación de Validación</title>

    <!-- Enlace a Bootstrap (CSS) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">

    <!-- Fuente de Google (Opcional) -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            max-width: 600px;
            width: 100%;
        }

        .notification {
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .notification h2 {
            font-size: 1.5rem;
            color: #0f5132;
        }

        .notification p {
            font-size: 1rem;
            color: #0f5132;
        }

        .btn-custom {
            background-color: #198754;
            color: white;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn-custom:hover {
            background-color: #145a32;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="notification">
            <h2>¡Gracias por registrarte!</h2>
            <p>Tu registro está siendo validado. Se activará tu cuenta en un lapso de 24 horas. Te avisaremos cuando esté lista.</p>

            <a href="Registrarse.php">
                <button class="btn btn-custom btn-lg mt-3">Completar Pago</button>
            </a>
        </div>
    </div>

    <!-- Enlace a Bootstrap (JS) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>

    <script src="js/bootstrap.min.js"></script>

</body>

</html>