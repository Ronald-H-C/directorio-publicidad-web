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
        $tarjeta_id = intval($_POST['tarjeta_id']);
        $nombre_completo = trim($_POST['nombre_completo']);
        $descripcion = trim($_POST['descripcion']);
        $whatsapp_numeros = isset($_POST['whatsapp']) ? array_map('trim', $_POST['whatsapp']) : [];
        $telefono_1 = trim($_POST['telefono_1']);
        $telefono_2 = trim($_POST['telefono_2']);
        $direccion = trim($_POST['direccion']);
        $email_contacto = trim($_POST['email_contacto']);
        $link_whatsapp = trim($_POST['link_whatsapp']);
        $link_facebook = trim($_POST['link_facebook']);
        $link_instagram = trim($_POST['link_instagram']);
        $sitio_web = trim($_POST['sitio_web']);
        $usuario_id = $_SESSION['user_id'];



        // Verificar que el servicio pertenece al usuario
        $query = "SELECT * FROM tarjetas_digitales WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':id' => $tarjeta_id, ':usuario_id' => $usuario_id]);
        $tarjeta = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$tarjeta) {
            throw new Exception("Servicio no encontrado o no tienes permisos para editarlo.");
        }

        // Rutas para imágenes


        $directorio_base = "uploads";
        $directorio_logotipos = "$directorio_base/logotipos/";
        $directorio_perfiles = "$directorio_base/perfiles/";
        $directorio_qr = "$directorio_base/qr/";

        if (!empty($_POST['ubicaciones_eliminadas'])) {
            // Obtener las ubicaciones eliminadas desde el formulario
            $ubicacionesEliminadas = explode(',', $_POST['ubicaciones_eliminadas']);
            // Filtrar solo valores numéricos
            $ubicacionesEliminadas = array_filter($ubicacionesEliminadas, 'is_numeric');

            if (!empty($ubicacionesEliminadas)) {
                $query = "DELETE FROM tarjeta_ubicaciones WHERE id IN (" . implode(',', array_fill(0, count($ubicacionesEliminadas), '?')) . ")";
                $stmt = $pdo->prepare($query);
                $stmt->execute($ubicacionesEliminadas);
            }
        } else {
            $ubicacionesEliminadas = []; // Asegurarse de que esté inicializada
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
                $query = "UPDATE tarjeta_ubicaciones SET enlace_google_maps = :enlace, latitud = :latitud, longitud = :longitud WHERE id = :id";
                $stmt = $pdo->prepare($query);
                $stmt->execute([
                    ':enlace' => $enlace,
                    ':latitud' => $latitud,
                    ':longitud' => $longitud,
                    ':id' => $ubicacion_id
                ]);
            } else {
                $query = "INSERT INTO tarjeta_ubicaciones (tarjeta_id, enlace_google_maps, latitud, longitud) VALUES (:tarjeta_id, :enlace, :latitud, :longitud)";
                $stmt = $pdo->prepare($query);
                $stmt->execute([
                    ':tarjeta_id' => $tarjeta_id,
                    ':enlace' => $enlace,
                    ':latitud' => $latitud,
                    ':longitud' => $longitud
                ]);
            }
        }



        // Asegurar que los directorios existen
        foreach ([$directorio_logotipos, $directorio_perfiles, $directorio_qr] as $directorio) {
            if (!is_dir($directorio)) {
                mkdir($directorio, 0755, true);
            }
        }

        // Subir imagen de logotipo
        $imagen_logotipo = $tarjeta['imagen_logotipo'];
        if (!empty($_FILES['imagen_logotipo']['name'])) {
            if (!empty($imagen_logotipo) && file_exists($imagen_logotipo)) {
                unlink($imagen_logotipo); // Eliminar imagen antigua
            }
            $imagen_logotipo = subirImagen($_FILES['imagen_logotipo'], $directorio_logotipos);
        }
        // Subir imagen de portada
        $imagen_perfil = $tarjeta['imagen_perfil'];
        if (!empty($_FILES['imagen_perfil']['name'])) {
            if (!empty($imagen_perfil) && file_exists($imagen_perfil)) {
                unlink($imagen_perfil); // Eliminar imagen antigua
            }
            $imagen_perfil = subirImagen($_FILES['imagen_perfil'], $directorio_perfiles);
        }
        // Subir imagen destacadas
        $imagen_qr = $tarjeta['imagen_qr'];
        if (!empty($_FILES['imagen_qr']['name'])) {
            if (!empty($imagen_qr) && file_exists($imagen_qr)) {
                unlink($imagen_qr); // Eliminar imagen antigua
            }
            $imagen_qr = subirImagen($_FILES['imagen_qr'], $directorio_qr);
        }

        // Actualizar servicio

        $query_update = "UPDATE tarjetas_digitales 
                         SET nombre_completo = :nombre_completo, descripcion = :descripcion, whatsapp = :whatsapp, 
                             telefono_1 = :telefono_1, telefono_2 = :telefono_2,direccion = :direccion, 
                             email_contacto = :email_contacto, 
                             link_whatsapp = :link_whatsapp, link_facebook = :link_facebook, 
                             link_instagram = :link_instagram, sitio_web = :sitio_web,
                             imagen_logotipo = :imagen_logotipo, imagen_perfil = :imagen_perfil, imagen_qr = :imagen_qr
                         WHERE id = :id AND usuario_id = :usuario_id";
        $stmt_update = $pdo->prepare($query_update);
        $stmt_update->execute([
            ':nombre_completo' => $nombre_completo,
            ':descripcion' => $descripcion,
            ':whatsapp' => json_encode($whatsapp_numeros), // Almacenar números de WhatsApp como JSON
            ':telefono_1' => $telefono_1,
            ':telefono_2' => $telefono_2,
            ':direccion' => $direccion,
            ':email_contacto' => $email_contacto,
            ':link_whatsapp' => $link_whatsapp,
            ':link_facebook' => $link_facebook,
            ':link_instagram' => $link_instagram,
            ':sitio_web' => $sitio_web,
            ':imagen_logotipo' => $imagen_logotipo,
            ':imagen_perfil' => $imagen_perfil,
            ':imagen_qr' => $imagen_qr,
            ':id' => $tarjeta_id,
            ':usuario_id' => $usuario_id
        ]);

        $_SESSION['mensaje'] = "La Tarjeta ha sido actualizado correctamente.";
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

// Redirigir de vuelta al formulario
header("Location: EdicionTarjeta.php?id=" . $tarjeta_id);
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
