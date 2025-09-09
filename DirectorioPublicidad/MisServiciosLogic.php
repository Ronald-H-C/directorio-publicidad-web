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
    // Verificar si se envió una solicitud POST para actualizar una publicidad
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        // Obtener los datos enviados
        $publicidad_id = $_POST['publicidad_id'];
        $titulo = $_POST['titulo'];
        $descripcion = $_POST['descripcion'];
        $contrasena_actual = $_POST['contrasena_actual'];

        // Verificar si la contraseña ingresada es correcta
        $sql = "SELECT contrasena FROM usuarios WHERE id = :usuario_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario || !password_verify($contrasena_actual, $usuario['contrasena'])) {
            throw new Exception("La contraseña actual no es correcta.");
        }

        // Actualizar la información de la publicidad en la base de datos
        $sql_update = "UPDATE publicidades 
                       SET titulo = :titulo, descripcion = :descripcion 
                       WHERE id = :publicidad_id AND usuario_id = :usuario_id";
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute([
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'publicidad_id' => $publicidad_id,
            'usuario_id' => $usuario_id
        ]);

        // Manejar la actualización de imágenes (opcional)
        if (!empty($_FILES['imagen_portada']['name'])) {
            $ruta_portada = "uploads/" . $_FILES['imagen_portada']['name'];
            move_uploaded_file($_FILES['imagen_portada']['tmp_name'], $ruta_portada);

            $sql_imagen = "UPDATE publicidades 
                           SET imagen_portada = :imagen_portada 
                           WHERE id = :publicidad_id AND usuario_id = :usuario_id";
            $stmt = $pdo->prepare($sql_imagen);
            $stmt->execute([
                'imagen_portada' => $ruta_portada,
                'publicidad_id' => $publicidad_id,
                'usuario_id' => $usuario_id
            ]);
        }

        // Redirigir al usuario con un mensaje de éxito
        $_SESSION['mensaje'] = "Servicio actualizado con éxito.";
        header("Location: MisServicios.php");
        exit();
    }

    // Consulta para obtener los servicios del usuario
    $sql = "SELECT p.id, p.titulo, p.descripcion, p.fecha_publicacion, c.nombre AS categoria, p.imagen_portada 
            FROM publicidades p
            INNER JOIN categorias c ON p.categoria_id = c.id
            WHERE p.usuario_id = :usuario_id
            ORDER BY p.fecha_publicacion DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
    $stmt->execute();

    // Obtener los resultados
    $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los servicios: " . $e->getMessage());
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header("Location: MisServicios.php");
    exit();
}
