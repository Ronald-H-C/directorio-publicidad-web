<?php
// Incluir la conexión a la base de datos
include 'Conexion.php';

// Iniciar sesión y verificar que el usuario está autenticado
session_start();
// Verifica si el usuario está autenticado y si es un administrador
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: IniciarSesión.php');
    exit();
}

$usuario_id = $_SESSION['user_id'];



if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_servicio'])) {
    try {
        // Recoger datos del formulario
        $titulo = htmlspecialchars(trim($_POST['titulo']));
        $direccion = htmlspecialchars(trim($_POST['direccion']));
        $telefono_1 = htmlspecialchars(trim($_POST['telefono_1']));
        $telefono_2 = htmlspecialchars(trim($_POST['telefono_2']));
        $google_maps_links = $_POST['google_maps'] ?? []; // Enlaces de Google Maps
        // $whatsapp = htmlspecialchars(trim($_POST['whatsapp']));
        $email_contacto = htmlspecialchars(trim($_POST['email_contacto']));
        $link_whatsapp = htmlspecialchars(trim($_POST['link_whatsapp']));
        $link_facebook = htmlspecialchars(trim($_POST['link_facebook']));
        $link_instagram = htmlspecialchars(trim($_POST['link_instagram']));
        $link_tiktok = htmlspecialchars(trim($_POST['link_tiktok']));
        $sitio_web = htmlspecialchars(trim($_POST['sitio_web']));
        $categoria_id = (int)$_POST['categoria_id'];
        $descripcion = htmlspecialchars(trim($_POST['descripcion']));
        $google_maps_links = $_POST['google_maps'] ?? []; // Enlaces de Google Maps
        $horarios_atencion = htmlspecialchars(trim($_POST['horarios_atencion']));
        $link_youtube = htmlspecialchars(trim($_POST['link_youtube']));
        $link_video = htmlspecialchars(trim($_POST['link_video']));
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
        if (empty($titulo) || empty($direccion) || empty($email_contacto) || !$categoria_id) {
            throw new Exception("Por favor, completa todos los campos obligatorios.");
        }

        // Obtener datos del plan del usuario y verificar límite de publicaciones
        $query_plan = "SELECT u.publicaciones_realizadas, p.limite_publicaciones 
                        FROM usuarios u 
                        JOIN planes p ON u.plan_id = p.id 
                        WHERE u.id = :usuario_id";
        $stmt_plan = $pdo->prepare($query_plan);
        $stmt_plan->execute([':usuario_id' => $usuario_id]);
        $datos_usuario = $stmt_plan->fetch(PDO::FETCH_ASSOC);

        if (!$datos_usuario) {
            throw new Exception("No se encontró información del plan del usuario.");
        }

        $publicaciones_realizadas = $datos_usuario['publicaciones_realizadas'];
        $limite_publicaciones = $datos_usuario['limite_publicaciones'];

        if ($publicaciones_realizadas >= $limite_publicaciones) {
            throw new Exception("Has alcanzado el límite de publicaciones permitidas para tu plan.");
        }

        // Directorio de subida de imágenes
        $uploads_dir = 'uploads';

        // Procesar imágenes
        $imagen_logotipo = null;
        $imagen_portada = null;
        $imagen_destacada = null;
        $imagenes_adicionales = [];

        // Subir imagen logotipo
        if (isset($_FILES['imagen_logotipo']) && $_FILES['imagen_logotipo']['error'] == 0) {
            $imagen_logotipo = $uploads_dir . '/logotipos/' . uniqid() . '_' . basename($_FILES['imagen_logotipo']['name']);
            if (!move_uploaded_file($_FILES['imagen_logotipo']['tmp_name'], $imagen_logotipo)) {
                throw new Exception("Error al subir la imagen del logotipo.");
            }
        }

        // Subir imagen de portada
        if (isset($_FILES['imagen_portada']) && $_FILES['imagen_portada']['error'] == 0) {
            $imagen_portada = $uploads_dir . '/portadas/' . uniqid() . '_' . basename($_FILES['imagen_portada']['name']);
            if (!move_uploaded_file($_FILES['imagen_portada']['tmp_name'], $imagen_portada)) {
                throw new Exception("Error al subir la imagen de portada.");
            }
        }
        // Subir imagen destacada
        if (isset($_FILES['imagen_destacada']) && $_FILES['imagen_destacada']['error'] == 0) {
            $imagen_destacada = $uploads_dir . '/destacadas/' . uniqid() . '_' . basename($_FILES['imagen_destacada']['name']);
            if (!move_uploaded_file($_FILES['imagen_destacada']['tmp_name'], $imagen_destacada)) {
                throw new Exception("Error al subir la imagen destacada.");
            }
        }

        // Subir imágenes adicionales
        if (isset($_FILES['imagenes_adicionales']) && count($_FILES['imagenes_adicionales']['name']) > 0) {
            foreach ($_FILES['imagenes_adicionales']['name'] as $index => $image) {
                if ($_FILES['imagenes_adicionales']['error'][$index] == 0) {
                    $imagen_adicional = $uploads_dir . '/adicionales/' . uniqid() . '_' . basename($image);
                    if (move_uploaded_file($_FILES['imagenes_adicionales']['tmp_name'][$index], $imagen_adicional)) {
                        $imagenes_adicionales[] = $imagen_adicional;
                    } else {
                        throw new Exception("Error al subir la imagen adicional: $image");
                    }
                }
            }
        }

        // Iniciar transacción para insertar datos en la base de datos
        $pdo->beginTransaction();


        // Insertar el servicio
        $sql = "INSERT INTO publicidades (titulo, direccion, telefono_1, telefono_2, whatsapp, email_contacto, link_whatsapp, link_facebook, link_instagram, link_tiktok, sitio_web, descripcion, imagen_logotipo, imagen_portada, imagen_destacada, categoria_id, usuario_id, horarios_atencion, link_youtube, link_video) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $titulo,
            $direccion,
            $telefono_1,
            $telefono_2,
            $whatsapp_json, // JSON con los números de WhatsApp
            $email_contacto,
            $link_whatsapp,
            $link_facebook,
            $link_instagram,
            $link_tiktok,
            $sitio_web,
            $descripcion,
            $imagen_logotipo,
            $imagen_portada,
            $imagen_destacada,
            $categoria_id,
            $usuario_id,
            $horarios_atencion,
            $link_youtube,
            $link_video,
        ]);

        // Obtener el ID de la publicidad insertada
        $publicidad_id = $pdo->lastInsertId();

        // Procesar y guardar los enlaces de Google Maps
        $sql_ubicacion = "INSERT INTO ubicaciones (publicidad_id, enlace_google_maps, latitud, longitud) VALUES (?, ?, ?, ?)";
        $stmt_ubicacion = $pdo->prepare($sql_ubicacion);

        foreach ($google_maps_links as $link) {
            if (!empty($link)) {
                // Extraer coordenadas (latitud y longitud) del enlace
                $pattern = '/@([-.\d]+),([-.\d]+)/';
                if (preg_match($pattern, $link, $matches)) {
                    $latitud = $matches[1];
                    $longitud = $matches[2];

                    // Insertar la ubicación en la tabla
                    $stmt_ubicacion->execute([$publicidad_id, $link, $latitud, $longitud]);
                } else {
                    throw new Exception("El enlace de Google Maps no contiene coordenadas válidas: $link");
                }
            }
        }


        // Insertar imágenes adicionales
        if (!empty($imagenes_adicionales)) {
            $sql_imagenes = "INSERT INTO imagenes_carrusel (publicidad_id, imagen_url) VALUES (?, ?)";
            $stmt_imagenes = $pdo->prepare($sql_imagenes);
            foreach ($imagenes_adicionales as $imagen) {
                $stmt_imagenes->execute([$publicidad_id, $imagen]);
            }
        }

        // Actualizar el contador de publicaciones realizadas
        $query_update = "UPDATE usuarios SET publicaciones_realizadas = publicaciones_realizadas + 1 WHERE id = :usuario_id";
        $stmt_update = $pdo->prepare($query_update);
        $stmt_update->execute([':usuario_id' => $usuario_id]);

        // Confirmar la transacción
        $pdo->commit();

        $_SESSION['success'] = "El servicio se ha agregado correctamente.";
        header("Location: AgregarServicioAdministrador.php");
        exit();
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['error'] = "Error: " . $e->getMessage();
        header("Location: AgregarServicioAdministrador.php");
        exit();
    }
}
