<?php
session_start();

// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesion.php');
    exit();
}

include('Conexion.php');

// Verifica si se proporcionó un ID de usuario
if (!isset($_GET['id'])) {
    die("ID de usuario no proporcionado.");
}

$id = intval($_GET['id']);
$usuario = null;

try {
    // Obtiene los datos del usuario para mostrar en el formulario
    $sql = "SELECT id, nombre_completo, nombre_usuario, email, numero_contacto, rol, estado, plan_id, fecha_registro FROM usuarios WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        die("Usuario no encontrado.");
    }

    // Obtén la lista de planes disponibles
    $sql = "SELECT id, nombre FROM planes";
    $stmt = $pdo->query($sql);
    $planes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener datos: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_completo = $_POST['nombre_completo'];
    $email = $_POST['email'];
    $numero_contacto = $_POST['numero_contacto'];
    $rol = $_POST['rol'];
    $estado = $_POST['estado']; // Recibe el estado seleccionado
    $plan_id = isset($_POST['plan_id']) ? $_POST['plan_id'] : null;

    try {
        $pdo->beginTransaction();

        // Actualiza los datos del usuario
        $sql = "UPDATE usuarios SET nombre_completo = ?, email = ?, numero_contacto = ?, rol = ?, estado = ?, plan_id = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre_completo, $email, $numero_contacto, $rol, $estado, $plan_id, $id]);

        // Lógica especial para cambio a "Activo"
        if (($usuario['estado'] === 'inactivo' || $usuario['estado'] === 'pendiente') && $estado === 'activo') {
            if ($plan_id) {
                $sql = "SELECT duracion FROM planes WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$plan_id]);
                $plan = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($plan) {
                    $duracion = intval($plan['duracion']);

                    // Actualiza la fecha de vencimiento
                    $sql = "UPDATE usuarios SET fecha_vencimiento = DATE_ADD(NOW(), INTERVAL ? DAY) WHERE id = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$duracion, $id]);

                    // Registra el historial del plan
                    $sql = "INSERT INTO historial_planes (usuario_id, plan_id, fecha_inicio, fecha_fin)
                            VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? DAY))";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$id, $plan_id, $duracion]);
                }
            }
        }

        // Limpia la fecha de vencimiento si cambia a "Inactivo"
        if ($estado === 'inactivo') {
            $sql = "UPDATE usuarios SET fecha_vencimiento = NULL WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);
        }

        $pdo->commit();

        header('Location: GestionarUsuarios.php');
        exit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Error al actualizar el usuario: " . $e->getMessage());
    }
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Usuario</title>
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
        <h1>Editar Usuario</h1>
        <div class="card mt-4">
            <form method="POST">
                <div class="mb-3">
                    <label for="nombre_completo" class="form-label">Nombre Completo</label>
                    <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="numero_contacto" class="form-label">Número de Contacto</label>
                    <input type="text" class="form-control" id="numero_contacto" name="numero_contacto" value="<?php echo htmlspecialchars($usuario['numero_contacto']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="rol" class="form-label">Rol</label>
                    <select class="form-select" id="rol" name="rol">
                        <option value="administrador" <?php echo $usuario['rol'] === 'administrador' ? 'selected' : ''; ?>>Administrador</option>
                        <option value="usuario" <?php echo $usuario['rol'] === 'usuario' ? 'selected' : ''; ?>>Usuario</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select" id="estado" name="estado">
                        <option value="pendiente" <?php echo $usuario['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="activo" <?php echo $usuario['estado'] === 'activo' ? 'selected' : ''; ?>>Activo</option>
                        <option value="inactivo" <?php echo $usuario['estado'] === 'inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="plan_id" class="form-label">Plan</label>
                    <select class="form-select" id="plan_id" name="plan_id">
                        <option value="">Sin plan</option>
                        <?php foreach ($planes as $plan): ?>
                            <option value="<?php echo $plan['id']; ?>" <?php echo $usuario['plan_id'] == $plan['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($plan['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>



                <button type="submit" class="btn btn-primary w-100">Guardar cambios</button>
                <a href="GestionarUsuarios.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
            </form>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>