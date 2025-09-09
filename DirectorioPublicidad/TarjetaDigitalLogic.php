<?php


// Configuración de la base de datos
include 'Conexion.php';
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    die("Error: Usuario no autenticado.");
}

$usuario_id = $_SESSION['user_id'];

// Verificar si el usuario existe en la base de datos
$sql_check = "SELECT COUNT(*) FROM usuarios WHERE id = ?";
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->execute([$usuario_id]);
if ($stmt_check->fetchColumn() == 0) {
    die("Error: El usuario no existe en la base de datos.");
}

// Verificar si se enviaron los datos del formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_tarjeta'])) {
    try {
        // Obtener los datos enviados por el formulario
        $nombre_completo = $_POST['nombre_completo'];
        $cargo = $_POST['cargo'];
        $descripcion = $_POST['descripcion'];
        $telefono_1 = $_POST['telefono_1'];
        $telefono_2 = $_POST['telefono_2'] ?? null; // Opcional
        $direccion = $_POST['direccion'];
        $email_contacto = $_POST['email_contacto'];
        $google_maps_links = $_POST['google_maps'] ?? []; // Enlaces de Google Maps
        $link_whatsapp = $_POST['link_whatsapp'] ?? null; // Opcional
        $link_facebook = $_POST['link_facebook'] ?? null; // Opcional
        $link_instagram = $_POST['link_instagram'] ?? null; // Opcional
        $sitio_web = $_POST['sitio_web'] ?? null; // Opcional
        // Procesar números de WhatsApp
        if (isset($_POST['whatsapp']) && is_array($_POST['whatsapp'])) {
            $whatsapp_numeros = array_map('trim', $_POST['whatsapp']); // Limpiar espacios
            // Validar que los números no estén vacíos
            $whatsapp_numeros = array_filter($whatsapp_numeros, function ($numero) {
                return !empty($numero);
            });
            // Convertir el array a JSON
            $whatsapp_json = json_encode($whatsapp_numeros);
        } else {
            $whatsapp_json = json_encode([]); // Sin números de WhatsApp
        }
        // Validar datos obligatorios
        if (empty($nombre_completo) || empty($cargo) || empty($descripcion) || !$telefono_1) {
            throw new Exception("Por favor, completa todos los campos obligatorios.");
        }

        // Obtener datos del plan del usuario y verificar límite de publicaciones
        $query_plan = "SELECT 
        COALESCE(SUM(t.publicaciones_realizadas), 0) AS publicaciones_realizadas, 
        p.limite_publicaciones 
        FROM usuarios u
        JOIN planes p ON u.plan_id = p.id
        LEFT JOIN tarjetas_digitales t ON u.id = t.usuario_id
        WHERE u.id = :usuario_id
        GROUP BY p.limite_publicaciones";

        // Preparar y ejecutar la consulta
        $stmt_plan = $pdo->prepare($query_plan);
        $stmt_plan->execute([':usuario_id' => $usuario_id]);
        $datos_usuario = $stmt_plan->fetch(PDO::FETCH_ASSOC);

        if (!$datos_usuario) {
            throw new Exception("No se encontró información del plan del usuario.");
        }

        // Obtener valores
        $publicaciones_realizadas = $datos_usuario['publicaciones_realizadas'];
        $limite_publicaciones = $datos_usuario['limite_publicaciones'];

        // Validar límite de publicaciones antes de actualizar
        if ($publicaciones_realizadas >= $limite_publicaciones) {
            throw new Exception("Has alcanzado el límite de publicaciones permitidas para tu plan.");
        }

        // Directorio de subida de imágenes
        $uploads_dir = 'uploads';
        $imagen_logotipo = null;
        $imagen_perfil = null;
        $imagen_qr =  null;


        // Subir imagen logotipo
        if (isset($_FILES['imagen_logotipo']) && $_FILES['imagen_logotipo']['error'] == 0) {
            $imagen_logotipo = $uploads_dir . '/logotipos/' . uniqid() . '_' . basename($_FILES['imagen_logotipo']['name']);
            if (!move_uploaded_file($_FILES['imagen_logotipo']['tmp_name'], $imagen_logotipo)) {
                throw new Exception("Error al subir la imagen del logotipo.");
            }
        }
        // Subir imagen perfil
        if (isset($_FILES['imagen_perfil']) && $_FILES['imagen_perfil']['error'] == 0) {
            $imagen_perfil = $uploads_dir . '/perfiles/' . uniqid() . '_' . basename($_FILES['imagen_perfil']['name']);
            if (!move_uploaded_file($_FILES['imagen_perfil']['tmp_name'], $imagen_perfil)) {
                throw new Exception("Error al subir la imagen del perfil.");
            }
        }
        // Subir imagen perfil
        if (isset($_FILES['imagen_qr']) && $_FILES['imagen_qr']['error'] == 0) {
            $imagen_qr = $uploads_dir . '/qr/' . uniqid() . '_' . basename($_FILES['imagen_qr']['name']);
            if (!move_uploaded_file($_FILES['imagen_qr']['tmp_name'], $imagen_qr)) {
                throw new Exception("Error al subir la imagen del qr.");
            }
        }


        $publicaciones_realizadas = 0; // Inicializado en 0
        $pdo->beginTransaction();

        // Consulta para insertar la tarjeta digital
        $sql = "INSERT INTO tarjetas_digitales 
                (nombre_completo, cargo, descripcion, whatsapp, telefono_1, telefono_2, direccion, email_contacto, 
                 link_whatsapp, link_facebook, link_instagram, sitio_web, imagen_logotipo, imagen_perfil, 
                 imagen_qr, publicaciones_realizadas, usuario_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nombre_completo,
            $cargo,
            $descripcion,
            $whatsapp_json, // JSON con los números de WhatsApp
            $telefono_1,
            $telefono_2,
            $direccion,
            $email_contacto,
            $link_whatsapp,
            $link_facebook,
            $link_instagram,
            $sitio_web,
            $imagen_logotipo,
            $imagen_perfil,
            $imagen_qr,
            $publicaciones_realizadas,
            $usuario_id
        ]);

        $tarjeta_id = $pdo->lastInsertId();

        // Procesar y guardar los enlaces de Google Maps
        $sql_ubicacion = "INSERT INTO tarjeta_ubicaciones (tarjeta_id, enlace_google_maps, latitud, longitud) VALUES (?, ?, ?, ?)";
        $stmt_ubicacion = $pdo->prepare($sql_ubicacion);

        foreach ($google_maps_links as $link) {
            if (!empty($link)) {
                // Extraer coordenadas (latitud y longitud) del enlace
                $pattern = '/@([-.\d]+),([-.\d]+)/';
                if (preg_match($pattern, $link, $matches)) {
                    $latitud = $matches[1];
                    $longitud = $matches[2];

                    // Insertar la ubicación en la tabla
                    $stmt_ubicacion->execute([$tarjeta_id, $link, $latitud, $longitud]);
                } else {
                    throw new Exception("El enlace de Google Maps no contiene coordenadas válidas: $link");
                }
            }
        }
        // Actualizar el contador de publicaciones realizadas
        $query_update = "UPDATE tarjetas_digitales 
                        SET publicaciones_realizadas = publicaciones_realizadas + 1 
                        WHERE usuario_id = :usuario_id";
        $stmt_update = $pdo->prepare($query_update);
        $stmt_update->execute([':usuario_id' => $usuario_id]);

        // Verificar si se actualizó al menos un registro
        if ($stmt_update->rowCount() === 0) {
            throw new Exception("No se pudo actualizar el contador de publicaciones.");
        }

        $pdo->commit();
        $_SESSION['success'] = "La Tarjeta se ha creado correctamente.";
        header("Location: TarjetaDigital.php");
        exit();
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: AgregarServicio.php");
        exit();
    }
}
