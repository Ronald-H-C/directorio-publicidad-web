<?php
include('Conexion.php'); // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar los datos recibidos
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $titulo = trim($_POST['titulo']);
    $categoria = trim($_POST['categoria']);
    $descripcion = trim($_POST['descripcion']);
    $direccion = trim($_POST['direccion']);
    $telefono_1 = trim($_POST['telefono_1']);
    $telefono_2 = trim($_POST['telefono_2']);
    $whatsapp = trim($_POST['whatsapp']);
    $email_contacto = trim($_POST['email_contacto']);
    $sitio_web = trim($_POST['sitio_web']);

    if ($id <= 0 || empty($titulo) || empty($categoria) || empty($descripcion) || empty($direccion) || empty($telefono_1) || empty($email_contacto)) {
        echo "Error: Datos incompletos.";
        exit();
    }

    // Actualizar el registro en la base de datos
    $query = "UPDATE publicidad SET titulo = ?, categoria = ?, descripcion = ?, direccion = ?, telefono_1 = ?, telefono_2 = ?, whatsapp = ?, email_contacto = ?, sitio_web = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssssssssi', $titulo, $categoria, $descripcion, $direccion, $telefono_1, $telefono_2, $whatsapp, $email_contacto, $sitio_web, $id);

    if ($stmt->execute()) {
        // Redirigir con éxito
        header("Location: PaginaVisualizacion.php?mensaje=actualizado");
        exit();
    } else {
        echo "Error al actualizar el registro.";
    }
} else {
    echo "Método de solicitud no válido.";
}
