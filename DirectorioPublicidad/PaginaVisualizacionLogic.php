<?php
// Archivo de conexión a la base de datos
include('Conexion.php');

// Verificar si se ha recibido el ID de la publicidad
if (!isset($_GET['id']) || empty($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("No se ha proporcionado una publicidad válida.");
}

// Obtener el ID de la publicidad desde el parámetro GET
$publicidad_id = intval($_GET['id']);

try {
    // Consulta para obtener los datos principales de la publicidad
    $sql = "SELECT 
            p.titulo, 
            p.descripcion, 
            p.imagen_logotipo, 
            p.imagen_portada, 
            p.direccion, 
            p.telefono_1, 
            p.telefono_2, 
            p.whatsapp, 
            p.email_contacto, 
            p.sitio_web, 
            p.link_whatsapp, 
            p.link_facebook, 
            p.link_instagram, 
            p.link_video, 
            p.imagen_destacada, 
            p.horarios_atencion, -- Incluimos los horarios de atención
            p.link_tiktok, 
            p.link_youtube, 
            c.nombre AS categoria
        FROM publicidades p
        INNER JOIN categorias c ON p.categoria_id = c.id
        WHERE p.id = :publicidad_id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':publicidad_id', $publicidad_id, PDO::PARAM_INT);
    $stmt->execute();
    $publicidad = $stmt->fetch(PDO::FETCH_ASSOC);




    // Consulta para obtener las imágenes asociadas a la publicidad

    $sql_imagenes = "SELECT imagen_url FROM imagenes_carrusel WHERE publicidad_id = :publicidad_id";
    $stmt_imagenes = $pdo->prepare($sql_imagenes);
    $stmt_imagenes->bindParam(':publicidad_id', $publicidad_id, PDO::PARAM_INT);
    $stmt_imagenes->execute();
    $imagenes = $stmt_imagenes->fetchAll(PDO::FETCH_ASSOC);
    // Verificar si se encontró la publicidad
    if (!$publicidad) {
        die("La publicidad solicitada no existe.");
    }
    // Consulta para obtener todas las ubicaciones asociadas a la publicidad
    $sql_ubicaciones = "SELECT latitud, longitud FROM ubicaciones WHERE publicidad_id = :publicidad_id";
    $stmt_ubicaciones = $pdo->prepare($sql_ubicaciones);
    $stmt_ubicaciones->bindParam(':publicidad_id', $publicidad_id, PDO::PARAM_INT);
    $stmt_ubicaciones->execute();
    $ubicaciones = $stmt_ubicaciones->fetchAll(PDO::FETCH_ASSOC);

    // Verificar si hay al menos una ubicación registrada
    if (empty($ubicaciones)) {
        die("No se han registrado ubicaciones para esta publicidad.");
    }
} catch (PDOException $e) {
    die("Error al obtener los datos de la publicidad: " . $e->getMessage());
}
