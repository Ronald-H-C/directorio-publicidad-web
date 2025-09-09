<?php

include('Conexion.php');

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: IniciarSesion.php");
    exit();
}

// Obtener el ID del usuario desde la sesión
$usuario_id = $_SESSION['user_id'];

// Consulta para obtener los datos del usuario
$query = "SELECT nombre_completo, nombre_usuario, email, numero_contacto FROM usuarios WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    echo "Usuario no encontrado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">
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

        .card {
            background: rgba(255, 10, 10, 0.8);
            color: #fff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2), 0 4px 30px rgba(255, 255, 255, 0.3);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: rgba(0, 0, 0, 0.3);
            font-weight: bold;
            text-align: center;
        }

        .btn-custom {
            background-color: #ff5722;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: #e64a19;
        }

        .alert {
            text-align: center;
        }

        .error-message {
            color: #ffcccb;
            font-size: 0.875rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container mt-5 mb-5">
        <a href="index.php" class="btn btn-primary mb-3">
            <i class="bi bi-house"></i> Volver a la Página Principal
        </a>
        <div class="row">
            <!-- Editar Información Personal -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Editar Información Personal
                    </div>
                    <div class="card-body">
                        <!-- Mensaje de error -->
                        <?php if (isset($_GET['mensaje_informacion'])): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($_GET['mensaje_informacion']); ?>
                            </div>
                        <?php endif; ?>

                        <form action="MiPerfilLogic.php" method="POST">
                            <input type="hidden" name="accion" value="editar_informacion">

                            <div class="mb-3">
                                <label for="nombre_completo" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" value="<?= htmlspecialchars($usuario['nombre_completo']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="nombre_usuario" class="form-label">Nombre de Usuario</label>
                                <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" value="<?= htmlspecialchars($usuario['nombre_usuario']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="numero_contacto" class="form-label">Número de Contacto</label>
                                <input type="text" class="form-control" id="numero_contacto" name="numero_contacto" value="<?= htmlspecialchars($usuario['numero_contacto']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="password_actual" class="form-label">Contraseña Actual</label>
                                <input type="password" class="form-control" id="password_actual" name="password_actual" required>
                            </div>

                            <?php if (isset($_GET['error_password'])): ?>
                                <div class="error-message">
                                    <?= htmlspecialchars($_GET['error_password']); ?>
                                </div>
                            <?php endif; ?>

                            <button type="submit" class="btn btn-primary w-100">Actualizar Información</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cambiar Contraseña -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Cambiar Contraseña
                    </div>
                    <div class="card-body">
                        <!-- Mensaje de error -->
                        <?php if (isset($_GET['mensaje_contrasena'])): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($_GET['mensaje_contrasena']); ?>
                            </div>
                        <?php endif; ?>

                        <form action="MiPerfilLogic.php" method="POST">
                            <input type="hidden" name="accion" value="cambiar_contrasena">

                            <div class="mb-3">
                                <label for="password_actual" class="form-label">Contraseña Actual</label>
                                <input type="password" class="form-control" id="password_actual" name="password_actual" required>
                            </div>

                            <div class="mb-3">
                                <label for="nueva_password" class="form-label">Nueva Contraseña</label>
                                <input type="password" class="form-control" id="nueva_password" name="nueva_password" required>
                            </div>

                            <div class="mb-3">
                                <label for="confirmar_password" class="form-label">Confirmar Nueva Contraseña</label>
                                <input type="password" class="form-control" id="confirmar_password" name="confirmar_password" required>
                            </div>

                            <?php if (isset($_GET['error_contrasena'])): ?>
                                <div class="error-message">
                                    <?= htmlspecialchars($_GET['error_contrasena']); ?>
                                </div>
                            <?php endif; ?>

                            <button type="submit" class="btn btn-primary w-100">Actualizar Contraseña</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>