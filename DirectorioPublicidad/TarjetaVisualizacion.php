<?php
session_start();
// Archivo de conexión a la base de datos
include('Conexion.php');

// Verificar si se ha recibido el ID de la publicidad
if (!isset($_GET['id']) || empty($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("No se ha proporcionado una publicidad válida.");
}

// Obtener el ID de la publicidad desde el parámetro GET
$tarjeta_id = intval($_GET['id']);


try {
    // Consulta para obtener los datos principales de la tarjeta digital, incluyendo las imágenes
    // Consulta para obtener los datos principales de la tarjeta digital
    $sql = "SELECT 
                td.nombre_completo, 
                td.cargo, 
                td.descripcion, 
                td.whatsapp, 
                td.telefono_1, 
                td.telefono_2, 
                td.direccion, 
                td.email_contacto, 
                td.link_whatsapp, 
                td.link_facebook, 
                td.link_instagram, 
                td.sitio_web, 
                td.imagen_logotipo, 
                td.imagen_perfil, 
                td.imagen_qr 
            FROM tarjetas_digitales td
            WHERE td.id = :tarjeta_id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':tarjeta_id', $tarjeta_id, PDO::PARAM_INT);
    $stmt->execute();
    $tarjeta = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los datos de la tarjeta: " . $e->getMessage());
}


?>
<?php
// Consulta para obtener ubicaciones asociadas a la tarjeta
$sql = "
    SELECT 
        u.latitud,
        u.longitud,
        u.enlace_google_maps
    FROM tarjeta_ubicaciones u
    INNER JOIN tarjetas_digitales t ON u.tarjeta_id = t.id
    WHERE u.tarjeta_id = :tarjeta_id
";

// Preparar y ejecutar la consulta
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':tarjeta_id', $tarjeta_id, PDO::PARAM_INT);
$stmt->execute();

// Obtener los resultados como un arreglo asociativo
$ubicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($ubicaciones)) {
    echo "No se encontraron ubicaciones para esta tarjeta.";
    exit;
}

// Convertir los datos a JSON para usarlos en el mapa
$ubicaciones_json = json_encode($ubicaciones);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualización de Tarjeta Digital</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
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

        /* Establecer box-sizing globalmente */
        * {
            box-sizing: border-box;
        }

        /* Fondo degradado para el encabezado */
        .header-bg {
            background: transparent;
            /* Fondo completamente transparente */
            height: 30px;
            border-bottom-left-radius: 50% 110%;
            border-bottom-right-radius: 50% 0%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Contenedor de la tarjeta con borde redondeado */
        .card {
            max-width: 50%;
            margin: 0 auto;
            /* Elimina el margen negativo */
            background-color: #fff;
            border-radius: 1rem;
            /* Bordes redondeados */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 0;
            /* Sin padding interno */
            text-align: center;
            overflow: hidden;
            /* Asegura que los bordes se recorten si es necesario */
        }

        /* Imagen de perfil */
        .profile-img {
            width: 250px;
            height: 250px;
            margin: -120px auto 0;
            border-radius: 50%;
            border: 5px solid #fff;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
        }

        .info h1 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #5115dd;
            margin: 0;
        }

        .info p {
            margin: 0.5rem 0;
            color: #4c34d6;
        }

        /* Estilos de redes sociales */


        /* Estilos para el botón de contacto */
        .contact-button {
            display: block;
            background: linear-gradient(135deg, #501823, #ff0a0a);
            color: #fff;
            padding: 0.5rem;
            border-radius: 8px;
            text-align: center;
            margin: 1rem auto;
            width: 90%;
            font-weight: bold;

            border-right: 4px solid #000;
            border-bottom: 6px solid #000;
            border-left: 4px solid #000;
        }

        /* Sección QR */
        .qr-section {
            border: 2px solid #4CAF50;
            border-radius: 8px;
            padding: 10px;
            width: 90%;
            margin: 1rem auto;
            background-color: #f1f1f1;
        }

        /* Mapa responsivo */
        .map-section iframe {
            width: 100%;
            height: 200px;
            border-radius: 8px;
            border: none;
        }

        .contenedor1 {
            background: linear-gradient(135deg, #501823, #ff0a0a);
            height: 200px;
            border-bottom-left-radius: 100% 0%;
            border-bottom-right-radius: 100% 0%;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 7px solid #000;

        }

        /* Estilos para pantallas pequeñas */
        @media (max-width: 640px) {
            .header-bg {
                height: 150px;
            }

            .card {
                max-width: 100%;
                margin: -80px auto 0;
                padding: 1rem;
            }

            .profile-img {
                width: 100px;
                height: 100px;
                margin: -50px auto 0;
            }

            h1 {
                font-size: 1.5rem;
            }

            .social-icons a {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }

            .map-section iframe {
                height: 150px;
            }
        }

        /* Aplicar gradiente al logotipo */
        .logo-section {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo-section img {

            height: auto;
            display: block;
        }

        .logo-section img {
            width: 30%;
            /* Ajusta el tamaño del logo */
            height: auto;
            object-fit: contain;
            transition: filter 0.3s ease;
            /* Transición suave al pasar el ratón */
        }

        /* Aplicar gradiente sobre la imagen utilizando mix-blend-mode */
        .logo-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #501823, #ff0a0a);
            /* Gradiente fuerte */
            mix-blend-mode: multiply;
            /* Combinamos el color con la imagen */
            border-radius: 10px;
            /* Bordes redondeados si es necesario */
            z-index: 1;
            /* Aseguramos que el gradiente esté encima de la imagen */
            border-right: 4px solid #000;
            border-bottom: 6px solid #000;
            border-left: 4px solid #000;

        }

        .logo-section img {
            position: relative;
            z-index: 2;
            /* Aseguramos que la imagen esté encima del gradiente */
        }

        /* Efecto hover para cambiar la imagen al pasar el ratón */
        .logo-section img:hover {
            filter: brightness(1.2);
            /* Aumenta el brillo del logotipo al pasar el ratón */
        }

        .parrafo {
            width: 90%;
            margin: 1rem auto;
            font-size: 18px;
            line-height: 1.6;
            padding: 0.5rem;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.05);
            border-left: 5px solid #ff5733;
            border-right: 5px solid #ff5733;
            color: #000000;
            border-radius: 8px;
            font-weight: bold;
            /* Añadido para aumentar el grosor de las letras */
        }

        .social-icons {
            display: flex;
            gap: 2rem;
        }

        .social-icons a {
            background: linear-gradient(145deg, #501823, #ff0a0a);
            /* Degradado en los botones */
            color: #fff;
            /* Color del ícono */
            width: 90px;
            height: 90px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            /* Bordes redondeados */
            font-size: 2.5rem;
            box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.4),
                -10px -10px 20px rgba(255, 255, 255, 0.2);
            /* Efecto de sombra 3D */
            transform: translateZ(0);
            /* Posición inicial plana */
            transition: all 0.3s ease-in-out;
            position: relative;
            /* Necesario para animaciones internas */
        }

        /* Efecto de profundidad estático */
        .social-icons a::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border-radius: 30px;
            z-index: -1;
            filter: blur(15px);
        }

        /* Animación de flotación constante */
        .social-icons a:hover {
            transform: translateY(-15px);
            /* Efecto de levantar el botón */
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.6),
                -5px -5px 15px rgba(255, 255, 255, 0.3);
            /* Sombra más intensa */
        }

        .social-icons a i {
            text-shadow: 1px 1px 20px rgba(255, 255, 255, 0.534);
            /* Brillo del ícono */
        }

        /* Estilos de mapa */

        #contenedor-del-mapa {
            width: calc(100% - 100px);
            /* Mantén el tamaño calculado */
            height: 500px;
            border-radius: 10px;
            margin-top: 20px;
            /* Esto asegura que el mapa se mantenga centrado, sin interferir con el centrado de la tarjeta */
            margin-left: auto;
            margin-right: auto;
        }




        .popup-content {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        /* Estilo para ícono personalizado (simula un pin de ubicación) */
        .custom-marker {
            position: relative;
            width: 50px;
            height: 70px;
            background-color: transparent;
        }

        .custom-marker img {
            position: absolute;
            top: -2px;
            left: 5px;
            width: 40px;
            height: 40px;
            border-radius: 100%;
            border: 3px solid #ee0000;
            /* Borde grueso de 5px y color azul */
            /* Hace que la imagen sea circular */
            box-shadow: 0 0 5px rgba(255, 1, 1, 0.5);
        }

        .custom-marker::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 15px 10px 0 10px;
            border-color: #ee0000 transparent transparent transparent;
            /* Pin en forma triangular */
        }
    </style>
</head>

<body class="bg-gray-200">

    <!-- Encabezado con fondo degradado -->
    <div class="header-bg"></div>

    <!-- Tarjeta principal -->
    <div class="card">
        <div class="contenedor1">
            <!-- Aquí puedes agregar más información si lo necesitas -->
        </div>
        <!-- Mostrar Imagen de Perfil -->

        <?php if ($tarjeta['imagen_perfil']) { ?>
            <div class="profile-img">
                <img src="<?php echo htmlspecialchars($tarjeta['imagen_perfil']); ?>" alt="Perfil de Andrés Camargo" class="w-full h-full object-cover">
            </div>
        <?php } ?>

        <!-- Información -->
        <div class="info">
            <h1><?= htmlspecialchars($tarjeta['nombre_completo']); ?></h1>
            <p><?= htmlspecialchars($tarjeta['cargo']); ?></p>
        </div>
        <!-- Sección del logotipo -->
        <!-- Mostrar Logotipo -->


        <?php if ($tarjeta['imagen_logotipo']) { ?>
            <div class="logo-section ">
                <img class="mb-4 mt-4" src="<?php echo htmlspecialchars($tarjeta['imagen_logotipo']); ?>" alt="Sin Límite">
            </div>
        <?php } ?>
        <!-- Redes sociales -->


        <div class="social-icons flex justify-center mt-4">
            <?php if ($tarjeta['link_whatsapp']) { ?>
                <a href="<?= htmlspecialchars($tarjeta['link_whatsapp']); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <?php } ?>
            <?php if ($tarjeta['link_facebook']) { ?>
                <a href="<?= htmlspecialchars($tarjeta['link_facebook']); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <?php } ?>
            <?php if ($tarjeta['link_instagram']) { ?>
                <a href="<?= htmlspecialchars($tarjeta['link_instagram']); ?>" target="_blank"><i class="fab fa-instagram"></i>
                </a>
            <?php } ?>
            <?php if ($tarjeta['sitio_web']) { ?>
                <a href="<?= htmlspecialchars($tarjeta['sitio_web']); ?>" target="_blank"><i class="fas fa-globe"></i></a>
            <?php } ?>

        </div>

        <p class="parrafo"> <?= nl2br(htmlspecialchars($tarjeta['descripcion'])); ?></p>


        <!-- Sección de contacto -->
        <div class="contact-button">
            <h3 class="mb-3">CONTACTO</h3>
            <?php if (!empty($tarjeta['telefono_1'])): ?>
                <p><i class="fas fa-phone"></i> <?= htmlspecialchars($tarjeta['telefono_1']); ?></p>
            <?php endif; ?>
            <?php if (!empty($tarjeta['telefono_2'])): ?>
                <p><i class="fas fa-phone"></i> <?= htmlspecialchars($tarjeta['telefono_2']); ?></p>
            <?php endif; ?>
            <p class="texto_negro text-center"><strong>WhatsApp:</strong></p>
            <ul class="list-unstyled text-center">
                <?php
                // Decodificar el JSON de WhatsApp
                $whatsapp_numeros = json_decode($tarjeta['whatsapp'], true);

                if (!empty($whatsapp_numeros)) {
                    foreach ($whatsapp_numeros as $numero) {
                        // Sanitizar número eliminando caracteres no numéricos
                        $numero_sanitizado = preg_replace('/\D/', '', $numero);

                        // Validar que el número tiene el formato internacional
                        if (strlen($numero_sanitizado) >= 10) { // Ajustar longitud mínima según país
                            $link_whatsapp = 'https://api.whatsapp.com/send?phone=' . urlencode($numero_sanitizado);
                            echo '<li><a href="' . htmlspecialchars($link_whatsapp) . '" class="text-white fw-bold" target="_blank" rel="noopener">' . htmlspecialchars($numero) . '</a></li>';
                        } else {
                            echo '<li class="text-warning">Número no válido: ' . htmlspecialchars($numero) . '</li>';
                        }
                    }
                } else {
                    echo '<li class="text-muted">No se proporcionaron números de WhatsApp.</li>';
                }
                ?>
            </ul>
            <?php if (!empty($tarjeta['direccion'])): ?>
                <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($tarjeta['direccion']); ?></p>
            <?php endif; ?>
            <?php if (!empty($tarjeta['email_contacto'])): ?>
                <p> <i class="fas fa-envelope"></i> <?= htmlspecialchars($tarjeta['email_contacto']); ?></p>
            <?php endif; ?>


        </div>

        <!-- Sección del código QR -->
        <?php if (!empty($tarjeta['imagen_qr'])): ?>
            <div class="qr-section">
                <p class="font-semibold">Código QR</p>
                <div class="flex justify-center">
                    <img src="<?php echo htmlspecialchars($tarjeta['imagen_qr']); ?>" alt="Código QR" class="w-40 h-auto">
                </div>
            </div>
        <?php endif; ?>

        <!-- Sección de ubicación -->
        <p class="text">Nos encuentras en :</p>
        <div class="map-section mt-4">
            <div id="contenedor-del-mapa" style="height: 500px; width: 100%;" aria-label="Mapa interactivo de la ubicación"></div>

        </div>

    </div>
    <div class="header-bg"></div>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inicializar el mapa centrado en la primera ubicación
            var ubicaciones = <?php echo json_encode($ubicaciones); ?>;
            var map = L.map('contenedor-del-mapa').setView([ubicaciones[0].latitud, ubicaciones[0].longitud], 17);

            // Agregar capa base
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Ícono personalizado
            var customIcon = L.divIcon({
                html: `<img src="<?php echo htmlspecialchars($tarjeta['imagen_perfil']); ?>" alt="Logotipo" style="width:40px; height:40px; border-radius:50%;">`,
                className: 'custom-marker',
                iconSize: [50, 50]
            });

            // Agregar marcadores para todas las ubicaciones
            ubicaciones.forEach(function(ubicacion) {
                L.marker([ubicacion.latitud, ubicacion.longitud], {
                        icon: customIcon
                    })
                    .addTo(map)
                    .bindPopup(` <div style="text-align: center;"> <strong> <a href="https://www.google.com/maps?q=${ubicacion.latitud},${ubicacion.longitud}" target="_blank"> <h5 class="text-center text-danger"><?= htmlspecialchars($tarjeta['nombre_completo']); ?></h4> </a> </strong>  </div> `);
            });
        });
    </script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
</body>

</html>