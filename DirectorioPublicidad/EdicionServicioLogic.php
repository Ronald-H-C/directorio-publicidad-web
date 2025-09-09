<?php
session_start();
include('Conexion.php');

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    header("Location: IniciarSesion.php");
    exit();
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $servicio_id = intval($_POST['servicio_id']);
        $titulo = trim($_POST['titulo']);
        $descripcion = trim($_POST['descripcion']);
        $categoria_id = intval($_POST['categoria_id']);
        $direccion = trim($_POST['direccion']);
        $telefono_1 = trim($_POST['telefono_1']);
        $telefono_2 = trim($_POST['telefono_2']);
        $whatsapp_numeros = isset($_POST['whatsapp']) ? array_map('trim', $_POST['whatsapp']) : [];
        $email_contacto = trim($_POST['email_contacto']);
        $sitio_web = trim($_POST['sitio_web']);
        $link_whatsapp = trim($_POST['link_whatsapp']);
        $link_facebook = trim($_POST['link_facebook']);
        $link_instagram = trim($_POST['link_instagram']);
        $link_tiktok = trim($_POST['link_tiktok']);
        $horarios_atencion = $_POST['horarios_atencion'];
        $link_youtube = $_POST['link_youtube'];
        $link_video = $_POST['link_video'];
        $usuario_id = $_SESSION['user_id'];



        // Verificar que el servicio pertenece al usuario
        $query = "SELECT * FROM publicidades WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':id' => $servicio_id, ':usuario_id' => $usuario_id]);
        $servicio = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$servicio) {
            throw new Exception("Servicio no encontrado o no tienes permisos para editarlo.");
        }

        // Rutas para imágenes

        $directorio_base = "uploads";
        $directorio_portadas = "$directorio_base/portadas/";
        $directorio_logotipos = "$directorio_base/logotipos/";
        $directorio_destacadas = "$directorio_base/destacadas/";
        $directorio_adicionales = "$directorio_base/adicionales/";

        // Eliminar ubicaciones marcadas
        if (!empty($_POST['ubicaciones_eliminadas'])) {
            $ubicacionesEliminadas = explode(',', $_POST['ubicaciones_eliminadas']);
            $query = "DELETE FROM ubicaciones WHERE id IN (" . implode(',', array_fill(0, count($ubicacionesEliminadas), '?')) . ")";
            $stmt = $pdo->prepare($query);
            $stmt->execute($ubicacionesEliminadas);
        }

        // Procesar las ubicaciones
        $ubicaciones_ids = $_POST['ubicacion_ids'] ?? [];
        $google_maps = $_POST['google_maps'] ?? [];

        foreach ($google_maps as $index => $enlace) {
            if (empty(trim($enlace))) continue;

            $ubicacion_id = $ubicaciones_ids[$index] ?? null;
            if (preg_match('/@([-0-9.]+),([-0-9.]+)/', $enlace, $matches)) {
                $latitud = $matches[1];
                $longitud = $matches[2];
            } else {
                throw new Exception("Formato del enlace inválido: $enlace");
            }

            if ($ubicacion_id) {
                $query = "UPDATE ubicaciones SET enlace_google_maps = :enlace, latitud = :latitud, longitud = :longitud WHERE id = :id";
                $stmt = $pdo->prepare($query);
                $stmt->execute([
                    ':enlace' => $enlace,
                    ':latitud' => $latitud,
                    ':longitud' => $longitud,
                    ':id' => $ubicacion_id
                ]);
            } else {
                $query = "INSERT INTO ubicaciones (publicidad_id, enlace_google_maps, latitud, longitud) VALUES (:publicidad_id, :enlace, :latitud, :longitud)";
                $stmt = $pdo->prepare($query);
                $stmt->execute([
                    ':publicidad_id' => $servicio_id,
                    ':enlace' => $enlace,
                    ':latitud' => $latitud,
                    ':longitud' => $longitud
                ]);
            }
        }
        // Asegurar que los directorios existen
        foreach ([$directorio_portadas, $directorio_logotipos, $directorio_destacadas, $directorio_adicionales] as $directorio) {
            if (!is_dir($directorio)) {
                mkdir($directorio, 0755, true);
            }
        }

        // Subir imagen de portada
        $imagen_portada = $servicio['imagen_portada'];
        if (!empty($_FILES['imagen_portada']['name'])) {
            if (!empty($imagen_portada) && file_exists($imagen_portada)) {
                unlink($imagen_portada); // Eliminar imagen antigua
            }
            $imagen_portada = subirImagen($_FILES['imagen_portada'], $directorio_portadas);
        }

        // Subir imagen de logotipo
        $imagen_logotipo = $servicio['imagen_logotipo'];
        if (!empty($_FILES['imagen_logotipo']['name'])) {
            if (!empty($imagen_logotipo) && file_exists($imagen_logotipo)) {
                unlink($imagen_logotipo); // Eliminar imagen antigua
            }
            $imagen_logotipo = subirImagen($_FILES['imagen_logotipo'], $directorio_logotipos);
        }

        // Subir imagen destacadas
        $imagen_destacada = $servicio['imagen_destacada'];
        if (!empty($_FILES['imagen_destacada']['name'])) {
            if (!empty($imagen_destacada) && file_exists($imagen_destacada)) {
                unlink($imagen_destacada); // Eliminar imagen antigua
            }
            $imagen_destacada = subirImagen($_FILES['imagen_destacada'], $directorio_destacadas);
        }

        // Manejar imágenes adicionales
        if (!empty($_FILES['imagenes']['name'][0])) {
            // Eliminar imágenes existentes
            $query_delete = "DELETE FROM imagenes_carrusel WHERE publicidad_id = :publicidad_id";
            $stmt_delete = $pdo->prepare($query_delete);
            $stmt_delete->execute([':publicidad_id' => $servicio_id]);

            // Subir imágenes nuevas
            foreach ($_FILES['imagenes']['tmp_name'] as $index => $tmp_name) {
                if ($_FILES['imagenes']['error'][$index] === UPLOAD_ERR_OK) {
                    $nombre_archivo = basename($_FILES['imagenes']['name'][$index]);
                    $ruta_final = $directorio_adicionales . uniqid() . "_" . $nombre_archivo;

                    if (move_uploaded_file($tmp_name, $ruta_final)) {
                        $query_insert = "INSERT INTO imagenes_carrusel (publicidad_id, imagen_url) VALUES (:publicidad_id, :imagen_url)";
                        $stmt_insert = $pdo->prepare($query_insert);
                        $stmt_insert->execute([':publicidad_id' => $servicio_id, ':imagen_url' => $ruta_final]);
                    }
                }
            }
        }
        //(imagen_destacada)
        // Actualizar servicio
        $query_update = "UPDATE publicidades 
                         SET titulo = :titulo, descripcion = :descripcion, categoria_id = :categoria_id, 
                             direccion = :direccion, telefono_1 = :telefono_1, telefono_2 = :telefono_2, 
                             whatsapp = :whatsapp, email_contacto = :email_contacto, sitio_web = :sitio_web, 
                             link_whatsapp = :link_whatsapp, link_facebook = :link_facebook, 
                             link_instagram = :link_instagram, link_tiktok= :link_tiktok,
                             horarios_atencion= :horarios_atencion,link_youtube= :link_youtube,
                             link_video= :link_video,imagen_logotipo = :imagen_logotipo,
                             imagen_portada = :imagen_portada, imagen_destacada = :imagen_destacada   
                         WHERE id = :id AND usuario_id = :usuario_id";
        $stmt_update = $pdo->prepare($query_update);
        $stmt_update->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion,
            ':categoria_id' => $categoria_id,
            ':direccion' => $direccion,
            ':telefono_1' => $telefono_1,
            ':telefono_2' => $telefono_2,
            ':whatsapp' => json_encode($whatsapp_numeros), // Almacenar números de WhatsApp como JSON
            ':email_contacto' => $email_contacto,
            ':sitio_web' => $sitio_web,
            ':link_whatsapp' => $link_whatsapp,
            ':link_facebook' => $link_facebook,
            ':link_instagram' => $link_instagram,
            ':link_tiktok' => $link_tiktok,
            ':horarios_atencion' => $horarios_atencion,
            ':link_youtube' => $link_youtube,
            ':link_video' => $link_video,
            ':imagen_logotipo' => $imagen_logotipo,
            ':imagen_portada' => $imagen_portada,
            ':imagen_destacada' => $imagen_destacada,
            ':id' => $servicio_id,
            ':usuario_id' => $usuario_id
        ]);

        $_SESSION['mensaje'] = "El servicio ha sido actualizado correctamente.";
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

// Redirigir de vuelta al formulario
header("Location: EdicionServicio.php?id=" . $servicio_id);
exit();

// Función para subir imágenes
function subirImagen($archivo, $directorio)
{
    if ($archivo['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = uniqid() . "_" . basename($archivo['name']);
        $ruta_final = $directorio . $nombre_archivo;

        if (move_uploaded_file($archivo['tmp_name'], $ruta_final)) {
            return $ruta_final;
        } else {
            throw new Exception("Error al subir el archivo: " . $archivo['name']);
        }
    } else {
        throw new Exception("Error en el archivo: " . $archivo['name']);
    }
}
