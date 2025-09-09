<?php
include('Conexion.php'); // Conexión a la base de datos
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: IniciarSesion.php");
    exit();
}

// Verificar si se recibe el ID del registro a editar
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Error: No se recibió un ID válido.";
    exit();
}

$id = intval($_GET['id']); // Asegurarse de que el ID sea un entero

// Obtener los datos del registro desde la base de datos
$query = "SELECT * FROM publicidad WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "No se encontró el registro.";
    exit();
}

$registro = $result->fetch_assoc();
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Publicidad</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Editar Publicidad</h2>
        <form action="EditarPaginaLogic.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($registro['id']); ?>">

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($registro['titulo']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="categoria" class="form-label">Categoría</label>
                <input type="text" class="form-control" id="categoria" name="categoria" value="<?php echo htmlspecialchars($registro['categoria']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="5" required><?php echo htmlspecialchars($registro['descripcion']); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="direccion" class="form-label">Dirección</label>
                <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo htmlspecialchars($registro['direccion']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="telefono_1" class="form-label">Teléfono 1</label>
                <input type="text" class="form-control" id="telefono_1" name="telefono_1" value="<?php echo htmlspecialchars($registro['telefono_1']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="telefono_2" class="form-label">Teléfono 2</label>
                <input type="text" class="form-control" id="telefono_2" name="telefono_2" value="<?php echo htmlspecialchars($registro['telefono_2']); ?>">
            </div>

            <div class="mb-3">
                <label for="whatsapp" class="form-label">WhatsApp</label>
                <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="<?php echo htmlspecialchars($registro['whatsapp']); ?>">
            </div>

            <div class="mb-3">
                <label for="email_contacto" class="form-label">Email</label>
                <input type="email" class="form-control" id="email_contacto" name="email_contacto" value="<?php echo htmlspecialchars($registro['email_contacto']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="sitio_web" class="form-label">Sitio Web</label>
                <input type="url" class="form-control" id="sitio_web" name="sitio_web" value="<?php echo htmlspecialchars($registro['sitio_web']); ?>">
            </div>

            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="PaginaVisualizacion.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>