<?php
include('PaginaVisualizacionLogic.php');

session_start();
include('Conexion.php');
// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    // Si no está logueado, redirigir al usuario al inicio de sesión
    header("Location: Inicio.php"); // Cambia 'login.php' por la ruta correcta de tu página de inicio de sesión
    exit();
}

$usuario_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$videoUrl = !empty($publicidad['link_video']) ? $publicidad['link_video'] : '';
$sql = "
    SELECT 
        u.latitud,
        u.longitud,
        u.enlace_google_maps,
        p.titulo,
        c.nombre AS categoria_nombre
    FROM ubicaciones u
    INNER JOIN publicidades p ON u.publicidad_id = p.id
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE u.publicidad_id = :publicidad_id
";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':publicidad_id', $publicidad_id, PDO::PARAM_INT);
$stmt->execute();

$ubicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title><?php echo htmlspecialchars($publicidad['titulo']); ?></title>


    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">

    <link href="css/vegas.min.css" rel="stylesheet">

    <link href="css/tooplate-barista.css" rel="stylesheet">
    <style>
        /* Estilo del encabezado de la barra lateral */
        .styled-header {
            background-color: #dc3545;
            /* Color rojo */
            color: #fff;
            font-weight: bold;
            padding: 0.75rem;
            border-radius: 0.25rem 0.25rem 0 0;
        }

        /* Imagen destacada */
        .image-container {
            width: 100%;
            /* Ocupa todo el ancho del card */
            padding-top: 100%;
            /* Hace que la altura sea igual al ancho, creando un cuadrado */
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            /* Evita que la imagen sobresalga */
            background-color: #f8f9fa;
            /* Fondo del contenedor */
        }

        .image-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* La imagen se ajusta sin distorsión */
            border-radius: 10px;
        }

        /* Barra lateral fija en pantallas grandes */
        .sidebar-container {
            position: sticky;
            top: 0;
        }

        /* Ajustes de diseño responsivo */
        @media (max-width: 992px) {
            .empty-space {
                display: none;
            }

            .featured-image {
                width: 100%;
            }

            .sidebar-container {
                width: 100%;
                margin-top: 1rem;
            }
        }


        /*  */
        @media (max-width: 768px) {

            .col-lg-8,
            .col-md-6,
            .col-sm-12 {
                width: 100%;
                padding: 0;
                margin: 0 auto;
            }

            .image-container img {
                width: 100%;
                height: auto;
                object-fit: contain;
                border-radius: 10px;
            }

            .sidebar {
                text-align: center;
            }

            .card-header.styled-header {
                font-size: 1.2rem;
            }
        }

        /* Reducir el tamaño de los botones */
        /* Reducir el tamaño total de los botones */
        /* Estilos generales para los botones */
        #seccion5 .btn-custom {
            padding: 6px 10px;
            /* Ajustar el relleno interno del botón */
            font-size: 12px;
            /* Tamaño más pequeño para el texto */
            border-radius: 5px;
            /* Mantener esquinas ligeramente redondeadas */
            width: 180px;
            /* Ancho fijo del botón */
            height: auto;
            /* Asegurar que se ajuste al contenido */
            display: flex;
            /* Alinear contenido del botón */
            flex-direction: column;
            /* Ícono arriba y texto abajo */
            align-items: center;
            /* Centrar ícono y texto */
            justify-content: center;
            /* Centrar verticalmente */
            text-decoration: none;
            /* Eliminar subrayado de los enlaces */
            background: linear-gradient(45deg, #ff0000, #8b0000);
            /* Efecto de degradado */
            color: white;
            /* Color del texto */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* Sombra sutil para botones */
            transition: transform 0.2s, box-shadow 0.2s;
            /* Animación suave */
        }

        /* Efecto hover en botones */
        #seccion5 .btn-custom:hover {
            transform: scale(1.1);
            /* Aumenta el tamaño ligeramente */
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
            /* Sombra más prominente */
        }

        /* Ajustar los íconos dentro de los botones */
        #seccion5 .btn-custom i {
            font-size: 18px;
            /* Tamaño más pequeño del ícono */
            margin-bottom: 4px;
            /* Espacio entre el ícono y el texto */
        }

        /* Ajustar el texto dentro de los botones */
        #seccion5 .btn-custom h4 {
            font-size: 12px;
            /* Tamaño más pequeño del texto */
            margin: 0;
            /* Eliminar márgenes adicionales */
        }

        /* Contenedor de los botones */
        #seccion5 ul {
            display: flex;
            /* Usa flexbox para alinear los botones */
            flex-wrap: wrap;
            /* Permitir que los botones se muevan a nuevas filas */
            justify-content: center;
            /* Centrar los botones horizontalmente */
            gap: 20px;
            /* Espaciado entre los botones */
            padding: 0;
            /* Eliminar el relleno interno del ul */
            margin: 0;
            /* Eliminar márgenes adicionales */
            list-style: none;
            /* Eliminar los puntos de la lista */
        }

        /* Ajustar el espaciado entre los botones */
        #seccion5 .social-icons {
            margin: 0;
            /* Sin márgenes adicionales */
        }

        /* Media query para pantallas pequeñas (celulares) */
        @media (max-width: 576px) {

            /* Pantallas menores a 576px */
            #seccion5 ul {
                gap: 10px;
                /* Reduce el espacio entre botones */
            }

            #seccion5 .btn-custom {
                width: 100px;
                /* Botones más pequeños */
            }

            #seccion5 .btn-custom h4 {
                font-size: 10px;
                /* Texto más pequeño */
            }

            #seccion5 .btn-custom i {
                font-size: 16px;
                /* Íconos más pequeños */
            }
        }

        /* Media query para pantallas medianas (tabletas) */
        @media (min-width: 577px) and (max-width: 768px) {
            #seccion5 .btn-custom {
                width: 110px;
                /* Botones ligeramente más grandes */
            }

            #seccion5 .btn-custom h4 {
                font-size: 11px;
                /* Ajuste del tamaño del texto */
            }
        }


        /*  */
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        /* Estilos de portada*/
        .hero {
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
            padding: 80px 20px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 200px;
            border-bottom: 15px solid #000000;
            overflow: hidden;
        }

        /* Fondo degradado superpuesto */
        .hero .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(145deg, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.2));
            z-index: 1;
        }

        /* Contenido de la portada */
        .hero .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            margin: 0 auto;
        }

        /* Título principal */

        /* Estilo para el texto principal */
        .fancy-title {
            font-size: 4rem;
            /* Tamaño grande para destacar */
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            /* Texto en mayúsculas */
            background: linear-gradient(145deg, #ffffff, #ffffff);
            /* Degradado dorado, plateado y guindo */
            background-size: 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient-animation 5s infinite;
            /* Animación del degradado */
            text-shadow: 2px 2px 0px rgba(0, 0, 0, 0.14);

            /* Sombra para resaltar */
            position: relative;
            transform: perspective(1000px) rotateX(0deg) rotateY(0deg);
            /* Posición inicial plana */
            transition: transform 0.5s ease-in-out;

            line-height: 1.2;
            /* Mejora el espaciado entre líneas para varias líneas de texto */
        }

        /* Responsivo para pantallas pequeñas */
        @media (max-width: 768px) {
            .fancy-title {
                font-size: 2.5rem;
                transform: scale(1);
                /* Quitar efecto de perspectiva en pantallas pequeñas */
            }
        }

        /* Título principal */
        .título-principal {
            font-size: 4rem;
            /* Tamaño grande para destacar */
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            /* Texto en mayúsculas */
            background: linear-gradient(145deg, #ffffff, #ffffff);
            /* Degradado dorado, plateado y guindo */
            background-size: 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient-animation 5s infinite;
            /* Animación del degradado */
            text-shadow: 2px 2px 0px rgba(0, 0, 0, 0.14);

            /* Sombra para resaltar */
            position: relative;
            transform: perspective(1000px) rotateX(0deg) rotateY(0deg);
            /* Posición inicial plana */
            transition: transform 0.5s ease-in-out;

            line-height: 1.2;
            /* Mejora el espaciado entre líneas para varias líneas de texto */
        }

        /* Responsivo para pantallas pequeñas */
        @media (max-width: 768px) {
            .título-principal {
                font-size: 2.5rem;
                transform: scale(1);
                /* Quitar efecto de perspectiva en pantallas pequeñas */
            }
        }


        /* ---------- */
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-custom {
            background-color: #007bff;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .carousel img {
            border-radius: 10px;
            transition: transform 0.5s ease;
        }

        .carousel img:hover {
            transform: scale(1.1);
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
            text-align: center;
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

        .texto_negro {
            color: #000000;
            text-align: center;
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
            width: 400px;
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

        .text-primary {
            background: linear-gradient(125deg, rgb(139, 7, 7), #ff0a0a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Botón flotante de WhatsApp */
        .btn-wsp {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background-color: #25d366;
            /* Color original */
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            transition: all 0.3s ease-in-out;
            text-decoration: none;
        }

        /* Cambiar color al pasar el mouse */
        .btn-wsp:hover {
            background-color: #d32f2f;
            /* Color rojo */
            transform: scale(1.1);
        }

        /* Cambiar color del icono al acercarse */
        .btn-wsp i {
            font-size: 30px;
            transition: color 0.3s ease-in-out;
        }

        .btn-wsp:hover i {
            color: #ffffff;
        }

        .custom-padding {
            padding-left: 70px;
            padding-right: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: sans-serif;
        }

        .container-bar {
            width: 100%;
            max-width: 50px;
            position: fixed;
            left: 0;
            top: 25%;
        }

        .container-bar a {
            display: block;
            width: 50px;
            height: 50px;
            line-height: 50px;
            text-align: center;
            text-decoration: none;
            font-size: 18px;
            position: relative;
            transition: all 500ms ease;
            color: #fff;
        }

        .container-bar a:hover {
            background: #1c1c1c;
        }

        /* Redes sociales */
        .container-bar .bi-facebook {
            background: #3b5998;
            border-radius: 0px 5px 0px 0px;
        }

        .container-bar .bi-youtube {
            background: #e52a23;
        }

        .container-bar .bi-tiktok {
            background: rgb(8, 8, 8);
        }

        .container-bar .bi-instagram {

            background: #FD68CC;
        }

        .container-bar .bi-whatsapp {
            background: #25d366;
            border-radius: 0px 0px 5px 0px;
        }



        .container-bar #title {
            position: absolute;
            background: #1c1c1c;
            padding: 0px 8px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            border-radius: 3px;
            font-size: 15px;
            top: 12px;
            left: 0px;
            transition: all 500ms ease;
            opacity: 0;
            visibility: hidden;
            z-index: -1;
        }

        .container-bar a:hover #title {
            opacity: 1;
            visibility: visible;
            left: 64px;
        }

        .container-bar #title:after {
            position: absolute;
            content: "";
            border-left: 7px solid transparent;
            border-right: 6px solid #1c1c1c;
            border-top: 7px solid transparent;
            border-bottom: 7px solid transparent;
            right: 100%;
            top: 8px;
        }

        #btn-social {
            display: none;
        }

        .bi-chevron-right {
            cursor: pointer;
            transition: all 0.4s;
            font-size: 12px;
            margin-bottom: 5px;
            display: inline-block;
            transform: rotate(180deg);
            color: #49b0e6;
        }

        #btn-social:checked~.bi-chevron-right {
            transform: rotate(0deg);
        }

        .icon-social {
            transition: all 0.4s;
            transform: translateX(0%);
            box-shadow: 0px 1px 10px rgba(0, 0, 0, 0.3);
        }

        #btn-social:checked~.icon-social {
            transform: translateX(-100%);
            box-shadow: 0px 1px 10px rgba(0, 0, 0, 0);
        }

        /* Indice Navegable*/
        /* Estilo para los botones 3D */
        .nav-link {
            display: block;
            background: linear-gradient(145deg, #ffffff, #dcdcdc);
            box-shadow: 4px 4px 6px #c8c8c8, -4px -4px 6px #ffffff;
            border-radius: 10px;
            padding: 10px 20px;
            margin-bottom: 10px;
            font-size: 1rem;
            font-weight: bold;
            color: #495057;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: linear-gradient(145deg, #dcdcdc, #ffffff);
            box-shadow: inset 4px 4px 6px #c8c8c8, inset -4px -4px 6px #ffffff;
            color: #007bff;
        }

        .nav-link i {
            font-size: 1.2rem;
            margin-right: 10px;
        }

        /* Ajustes adicionales para el contenedor */
        .sidebar {
            background-color: #f8f9fa;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            min-height: 100vh;
        }

        .sidebar h5 {
            font-weight: bold;
            color: #495057;
        }


        .main-content {
            flex-grow: 1;
        }

        .padding-car-imagen-destacada {
            width: 90%;
            /* Ancho del 100% del contenedor padre */
            max-width: 900px;
            /* Ancho máximo de 900 píxeles */
            height: 500px;
            /* Altura fija de 500 píxeles */
            max-height: 600px;
            /* Altura máxima de 600 píxeles */
        }

        .styled-header {
            background: linear-gradient(145deg, rgb(114, 2, 25), #ff0a0a);

            /* Fuente */
        }

        /* botones likes */
        .drts-bs-btn-group {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .drts-bs-btn {
            background: linear-gradient(145deg, #72b626, #a9f745);
            border: none;
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .drts-bs-btn:hover {
            background: linear-gradient(145deg, #72b626, #8ad834);
        }

        .drts-bs-btn:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Estrellas */
        .rating-container {
            text-align: center;
            margin-top: 20px;
        }

        .rating {
            display: inline-block;
            direction: rtl;
        }

        .rating .star {
            font-size: 30px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s;
        }

        .rating .star:hover,
        .rating .star:hover~.star,
        .rating .star.selected,
        .rating .star.selected~.star {
            color: #ffdd00;
        }

        .rating-value {
            margin-top: 10px;
            font-size: 18px;
        }

        /* Minimapa */
        /* Estilos para la insignia de "Destacado" */
        .badge-warning {
            background-color: #ffc107;
            color: #fff;
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 3px;
        }

        /* Estilos para la clasificación por estrellas */
        .rating .bi-star-fill {
            color: #ffdd00;
            /* Color de las estrellas llenas */
        }

        .rating .bi-star {
            color: #ccc;
            /* Color de las estrellas vacías */
        }

        /* Estilos para el ícono de la empresa */
        .bi-building-fill {
            font-size: 24px;
        }

        /* Estilos para el separador */
        .drts-display-group-element-separator {
            width: 2px;
            height: 20px;
            background-color: #000;
            margin-right: 10px;
        }

        /* ESTILOS PERSONALIZADOS PARA  Video*/
        .video-container {
            position: relative;
            width: 100%;
            max-width: 800px;
            /* Tamaño máximo del video */
            aspect-ratio: 16 / 9;
            /* Relación de aspecto */
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 24px;
            font-family: Arial, sans-serif;
            cursor: pointer;
            opacity: 1;
            transition: opacity 0.3s ease;
        }

        .video-overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }

        /* *** */
    </style>
</head>

<body>
    <main>
        <div class="container-fluid p-0">
            <!-- Portada -->
            <div class="hero" style="background-image: url('<?php echo htmlspecialchars($publicidad['imagen_portada'] ?: 'default_background.jpg'); ?>');">
                <div class="overlay"></div>
                <div class="hero-content">
                    <h1 class="fancy-title"><?php echo htmlspecialchars($publicidad['titulo']); ?></h1>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="MisServicios.php" class="btn btn-secondary mb-3">
                    <i class="bi bi-arrow-left"></i> Volver Atrás
                </a>
            <?php endif; ?>
            <a href="index.php" class="btn btn-primary mb-3">
                <i class="bi bi-house"></i> Volver a la Página Principal
            </a>
        </div>

        <!-- Imagen destacada y Barra lateral -->

        <div class="row">
            <div class="col-md-2"></div>
            <!-- Imagen destacada -->

            <div class="col-md-8 mb-4">
                <div class="container padding-car-imagen-destacada">
                    <div class="card p-2 d-flex align-items-center ">
                        <div class="image-container w-100">
                            <img src="<?php echo htmlspecialchars($publicidad['imagen_destacada']); ?>"
                                class="img-fluid rounded"
                                alt="ImagenDestacada"
                                style="width: 100%; height: auto; object-fit: contain; background-color: #fff; border-radius: 10px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Barra lateral -->
            <div class="col-md-2">
                <div class="card shadow-sm ">
                    <div class="card-header text-center styled-header">
                        <h5 class="mb-0 text-white">Indice de Contenidos</h5>
                    </div>
                    <div class="card-body p-3">
                        <nav class="sidebar">
                            <ul class="nav flex-column" id="toc">
                                <li class="nav-item">
                                    <a class="nav-link text-dark" href="#seccion1">
                                        <i class="bi bi-file-earmark-text-fill me-2"></i> 1. Detalles del Servicio
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-dark" href="#seccion2">
                                        <i class="bi bi-person-fill me-2"></i> 2. Información de Contacto
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-dark" href="#seccion3">
                                        <i class="bi bi-clock-fill me-2"></i> 3. Horarios de Atención
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-dark" href="#seccion4">
                                        <i class="bi bi-geo-alt-fill me-2"></i> 4. Ubicaciones de nuestras distintas sucursales
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-dark" href="#seccion5">
                                        <i class="bi bi-people-fill me-2"></i> 5. Redes Sociales
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>



        <!--LIKES E ICONOS DE ESTRELLAS  -->
        <div class="row justify-content-center align-items-center">
            <!-- Columna para "Featured" -->
            <div class="col-auto">
                <div class="d-flex align-items-center">
                    <span class="badge badge-warning mr-3" data-label-name="entity_featured">Destacado</span>
                </div>
            </div>

            <!-- Likes -->
            <div class="col-auto">
                <div class="drts-bs-btn-group">
                    <button id="likeButton" class="drts-bs-btn drts-bs-btn-success" onclick="incrementLikeCount()">
                        <i class="bi bi-hand-thumbs-up-fill me-2"></i>
                        <span id="likeLabel">Me gusta</span>
                        <span id="likeCount" class="drts-bs-ml-2">5</span>
                    </button>
                </div>
            </div>

            <!-- Estrellas -->
            <div class="col-auto">
                <div class="rating-container">
                    <div class="rating">
                        <span class="star" data-value="5">&#9733;</span>
                        <span class="star" data-value="4">&#9733;</span>
                        <span class="star" data-value="3">&#9733;</span>
                        <span class="star" data-value="2">&#9733;</span>
                        <span class="star" data-value="1">&#9733;</span>
                    </div>
                    <div class="rating-value">
                        Calificación: <span id="ratingValue">4.0</span>
                    </div>
                </div>
            </div>

            <!-- Columna para "Ubicación" -->
            <div class="col-auto">
                <div class="d-flex align-items-center">
                    <div class="drts-display-group-element-separator mr-2"></div>
                    <div data-name="entity_field_location_location" class="d-flex align-items-center">
                        <img src="https://directoriobo.com/wp-content/uploads/2024/08/Cochabamba-32x32.png" alt="Cochabamba" class="mr-2">
                        <span>Cochabamba, Bolivia</span>
                    </div>
                </div>
            </div>
        </div>
        <!--  -->
        <section id="seccion1">
            <!--DETALLE DEL SERVICIO-->
            <div class="row d-flex justify-content-center">
                <div class="card p-4 mb-4 ">
                    <div class="col-12 custom-padding ">

                        <h2 class="mb-4 text-primary text-center ">Detalles del Servicio</h2>
                        <h2 class="título-principal mb-4 text-primary text-center "><?php echo htmlspecialchars($publicidad['titulo']); ?></h2>

                        <p class="texto_negro"><strong>Categoría:</strong> <?php echo htmlspecialchars($publicidad['categoria']); ?></p>
                        <p class="texto_negro"><strong>Descripción:</strong> <?php echo nl2br(htmlspecialchars($publicidad['descripcion'])); ?></p>
                    </div>

                </div>

            </div>
        </section>
        <section id="seccion2">
            <!-- INFORMACION DE CONTACTO -->
            <div class="row justify-content-center">
                <div class="card p-4 mb-4 d-flex justify-content-center align-items-center">
                    <h2 class="mb-4 text-primary text-center">Información de Contacto</h2>
                    <p class="texto_negro text-center"><strong>Dirección:</strong> <?php echo htmlspecialchars($publicidad['direccion']); ?></p>
                    <p class="texto_negro text-center"><strong>Teléfono 1:</strong> <?php echo htmlspecialchars($publicidad['telefono_1']); ?></p>
                    <p class="texto_negro text-center"><strong>Teléfono 2:</strong> <?php echo htmlspecialchars($publicidad['telefono_2']); ?></p>
                    <p class="texto_negro text-center"><strong>WhatsApp:</strong></p>
                    <ul class="list-unstyled text-center">
                        <?php
                        // Decodificar el JSON de WhatsApp
                        $whatsapp_numeros = json_decode($publicidad['whatsapp'], true);

                        if (!empty($whatsapp_numeros)) {
                            foreach ($whatsapp_numeros as $numero) {
                                // Sanitizar número eliminando caracteres no numéricos
                                $numero_sanitizado = preg_replace('/\D/', '', $numero);

                                // Validar que el número tiene el formato internacional
                                if (strlen($numero_sanitizado) >= 10) { // Ajustar longitud mínima según país
                                    $link_whatsapp = 'https://api.whatsapp.com/send?phone=' . urlencode($numero_sanitizado);
                                    echo '<li><a href="' . htmlspecialchars($link_whatsapp) . '" class="text-danger fw-bold" target="_blank" rel="noopener">' . htmlspecialchars($numero) . '</a></li>';
                                } else {
                                    echo '<li class="text-warning">Número no válido: ' . htmlspecialchars($numero) . '</li>';
                                }
                            }
                        } else {
                            echo '<li class="text-muted">No se proporcionaron números de WhatsApp.</li>';
                        }
                        ?>
                    </ul>
                    <p class="texto_negro text-center"><strong>Correo Electrónico:</strong> <?php echo htmlspecialchars($publicidad['email_contacto']); ?></p>
                </div>
            </div>
        </section>

        <!-- CARRUSEL DE IMAGENES -->

        <div class="card mt-2 mb-4 ms-5 me-5 ">
            <div id="imagenesCarrusel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <?php foreach ($imagenes as $index => $imagen): ?>
                        <button type="button" data-bs-target="#imagenesCarrusel" data-bs-slide-to="<?php echo $index; ?>"
                            class="<?php echo $index === 0 ? 'active' : ''; ?>" aria-label="Slide <?php echo $index + 1; ?>"></button>
                    <?php endforeach; ?>
                </div>

                <!-- Contenedor de las imágenes del carrusel -->
                <div class="carousel-inner">
                    <?php foreach ($imagenes as $index => $imagen): ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                            <!-- Contenedor adicional para manejar la imagen -->
                            <div class="d-flex justify-content-center align-items-center" style="width: 100%; height: 500px; overflow: hidden;">
                                <!-- Imagen adaptada a la caja del carrusel sin recortes ni distorsión -->
                                <img src="<?php echo htmlspecialchars($imagen['imagen_url'] ?: 'default_image.jpg'); ?>"
                                    class="d-block"
                                    alt="Imagen <?php echo $index + 1; ?>"
                                    style="object-fit: contain; max-width: 100%; max-height: 100%; object-position: center;">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Controles para navegar entre las imágenes -->
                <button class="carousel-control-prev" type="button" data-bs-target="#imagenesCarrusel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#imagenesCarrusel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </div>

        <!-- Contenedor de Video-->
        <?php if (!empty($videoUrl)): ?>
            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="card p-4 mb-4 d-flex flex-column align-items-center shadow">
                        <!-- Video y overlay -->
                        <div class="video-container">
                            <iframe id="youtubeVideo" src="" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            <div class="video-overlay" onclick="playVideo()">▶ Reproducir Video</div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!-- **** -->
        <section id="seccion3">
            <!-- HORARIOS DE ATENCION -->
            <div class="row justify-content-center">
                <div class="card p-4 mb-4 d-flex justify-content-center align-items-center">
                    <h2 class="text-primary">Horarios de atención</h2>
                    <?php if (!empty($publicidad['horarios_atencion'])): ?>
                        <div class="texto_negro">
                            <?php
                            // Dividir la cadena por el carácter "|" y procesar cada horario
                            $horarios = explode('|', $publicidad['horarios_atencion']);
                            foreach ($horarios as $linea): ?>
                                <p class="texto_negro"><?php echo htmlspecialchars(trim($linea)); ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="texto_negro">No se han registrado horarios de atención.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <section id="seccion4">
            <!-- UBICACION DE LAS SUCURSALES -->
            <div class="row justify-content-center">
                <!-- Utiliza col-12 para móviles y col-md-8 para pantallas medianas -->
                <div class="card p-4 mb-4 d-flex flex-column align-items-center">
                    <h2 class="texto_negro text-center text-primary">Ubicaciones de nuestras distintas sucursales</h2>

                    <!-- Mapa centrado con estilo personalizado -->
                    <div id="contenedor-del-mapa" aria-label="Mapa interactivo de la ubicación"></div>
                </div>

            </div>
        </section>

        <section id="seccion5">
            <div class="row ">
                <div class="card p-4 mb-5">
                    <h2 class="mb-4 text-primary text-center">Redes Sociales</h2>
                    <ul>
                        <li class="social-icons">
                            <a href="<?php echo htmlspecialchars($publicidad['link_whatsapp']); ?>" target="_blank" class="btn btn-custom">
                                <i class="bi bi-whatsapp"></i>
                                <h4 class="text-white">WhatsApp</h4>
                            </a>
                        </li>
                        <li class="social-icons">
                            <a href="<?php echo htmlspecialchars($publicidad['link_facebook']); ?>" target="_blank" class="btn btn-custom">
                                <i class="bi bi-facebook"></i>
                                <h4 class="text-white">Facebook</h4>
                            </a>
                        </li>
                        <li class="social-icons">
                            <a href="<?php echo htmlspecialchars($publicidad['link_instagram']); ?>" target="_blank" class="btn btn-custom">
                                <i class="bi bi-instagram"></i>
                                <h4 class="text-white">Instagram</h4>
                            </a>
                        </li>
                        <li class="social-icons">
                            <a href="<?php echo htmlspecialchars($publicidad['link_tiktok']); ?>" target="_blank" class="btn btn-custom">
                                <i class="bi bi-tiktok"></i>
                                <h4 class="text-white">TikTok</h4>
                            </a>
                        </li>
                        <li class="social-icons">
                            <a href="<?php echo htmlspecialchars($publicidad['sitio_web']); ?>" target="_blank" class="btn btn-custom">
                                <i class="bi bi-globe"></i>
                                <h4 class="text-white">Sitio Web</h4>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>


        <!-- Botón flotante de WhatsApp -->
        <a href="<?php echo htmlspecialchars($publicidad['link_whatsapp']); ?>" class="btn-wsp btn btn-success position-fixed bottom-0 end-0 mb-3 me-3" target="_blank">
            <i class="bi bi-whatsapp"></i>
        </a>

        <div class="container-bar">
            <input type="checkbox" id="btn-social" />
            <label for="btn-social" class="bi bi-chevron-right"></label>
            <div class="icon-social">



                <a href="<?php echo htmlspecialchars($publicidad['link_whatsapp']); ?>" target="_blank" class="bi bi-whatsapp">
                    <span id="title">WhatsApp</span>
                </a>
                <a href="<?php echo htmlspecialchars($publicidad['link_instagram']); ?>" target="_blank" class="bi bi-instagram">
                    <span id="title">Instagram</span>
                </a>

                <a href="<?php echo htmlspecialchars($publicidad['link_youtube']); ?>" target="_blank" class="bi bi-youtube">
                    <span id="title">Youtube</span>
                </a>
                <a href=" <?php echo htmlspecialchars($publicidad['link_facebook']); ?>" class="bi bi-facebook" target="_blank">
                    <span id="title">Facebook</span>
                </a>
                <a href="<?php echo htmlspecialchars($publicidad['link_tiktok']); ?>" target="_blank" class="bi bi-tiktok">
                    <span id="title">TikTok</span>
                </a>



            </div>
        </div>


        <!-- Leaflet JS -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

        <!-- JavaScript -->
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
                    html: `<img src="<?php echo htmlspecialchars($publicidad['imagen_logotipo']); ?>" alt="Logotipo" style="width:40px; height:40px; border-radius:50%;">`,
                    className: 'custom-marker',
                    iconSize: [50, 50]
                });

                // Agregar marcadores para todas las ubicaciones
                ubicaciones.forEach(function(ubicacion) {
                    L.marker([ubicacion.latitud, ubicacion.longitud], {
                            icon: customIcon
                        })
                        .addTo(map)
                        .bindPopup(` <div style="text-align: center;"> <strong> <a href="https://www.google.com/maps?q=${ubicacion.latitud},${ubicacion.longitud}" target="_blank"> <h5 class="text-center text-danger">${ubicacion.titulo}</h4> </a> </strong> <p style="color: black; font-size: 12px;">Categoría: ${ubicacion.categoria_nombre}</p> </div> `);
                });
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const btnWsp = document.querySelector('.btn-wsp');

                btnWsp.addEventListener('click', () => {
                    btnWsp.classList.add('clicked'); // Añade una clase temporal para el clic
                    setTimeout(() => {
                        btnWsp.classList.remove('clicked'); // Elimina la clase para restaurar comportamiento
                    }, 300); // Duración del efecto
                });

                let lastScrollTop = 0;
                window.addEventListener('scroll', () => {
                    const scrollTop = window.scrollY || document.documentElement.scrollTop;
                    if (scrollTop > lastScrollTop) {
                        // Ocultar botón al bajar
                        btnWsp.classList.add('hide');
                        btnWsp.classList.remove('show');
                    } else {
                        // Mostrar botón al subir
                        btnWsp.classList.add('show');
                        btnWsp.classList.remove('hide');
                    }
                    lastScrollTop = scrollTop;
                });
            });
        </script>
        <script>
            let likeCount = 5;

            function incrementLikeCount() {
                likeCount++;
                document.getElementById('likeCount').textContent = likeCount;
                localStorage.setItem('likeCount', likeCount);
            }

            document.addEventListener('DOMContentLoaded', (event) => {
                if (localStorage.getItem('likeCount')) {
                    likeCount = parseInt(localStorage.getItem('likeCount'));
                    document.getElementById('likeCount').textContent = likeCount;
                }
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', (event) => {
                const stars = document.querySelectorAll('.star');
                let ratingValue = parseInt(localStorage.getItem('rating')) || 4;

                // Set initial rating
                updateStars(ratingValue);
                document.getElementById('ratingValue').textContent = ratingValue;

                stars.forEach(star => {
                    star.addEventListener('click', () => {
                        ratingValue = star.getAttribute('data-value');
                        localStorage.setItem('rating', ratingValue);
                        updateStars(ratingValue);
                        document.getElementById('ratingValue').textContent = ratingValue;
                    });
                });

                function updateStars(rating) {
                    stars.forEach(star => {
                        if (star.getAttribute('data-value') <= rating) {
                            star.classList.add('selected');
                        } else {
                            star.classList.remove('selected');
                        }
                    });
                }
            });
        </script>
        <script>
            // Función para convertir el enlace corto de YouTube (youtu.be) al formato embed
            function convertirEnlaceYoutube(url) {
                const regex = /youtu\.be\/([a-zA-Z0-9_-]+)/;
                const match = url.match(regex);
                if (match) {
                    return `https://www.youtube.com/embed/${match[1]}?autoplay=0&rel=0`;
                }

                // También manejamos los enlaces largos de YouTube
                const regexLong = /youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/)([a-zA-Z0-9_-]+)/;
                const matchLong = url.match(regexLong);
                if (matchLong) {
                    return `https://www.youtube.com/embed/${matchLong[1]}?autoplay=0&rel=0`;
                }

                return url; // Si no es un enlace válido, devolver el enlace original
            }

            // Asignar el enlace convertido al iframe
            const youtubeLink = "<?php echo htmlspecialchars($videoUrl); ?>"; // Cambia este enlace por el que necesites
            const iframe = document.getElementById('youtubeVideo');
            iframe.src = convertirEnlaceYoutube(youtubeLink);

            // Función para controlar la reproducción del video al hacer clic en el overlay
            function playVideo() {
                const overlay = document.querySelector('.video-overlay');
                const src = iframe.src;

                // Activar autoplay
                iframe.src = src.replace("autoplay=0", "autoplay=1");
                overlay.classList.add('hidden');
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
</body>

</html>