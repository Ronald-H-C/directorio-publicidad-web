<?php
session_start();
include('Conexion.php'); // Incluye la conexión PDO

// Número de publicaciones por página
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Obtener todas las publicidades activas cuya empresa no tenga un plan expirado
$sql = "SELECT 
        p.id, 
        p.titulo, 
        p.descripcion, 
        p.imagen_logotipo AS imagen_url, 
        p.es_destacado,
        p.direccion, 
        p.telefono_1, 
        p.telefono_2, 
        p.whatsapp, 
        c.nombre AS categoria,
        COALESCE(AVG(cal.estrellas), 0) AS calificacion_promedio
    FROM publicidades p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    LEFT JOIN calificaciones cal ON cal.publicidad_id = p.id
    LEFT JOIN usuarios u ON p.usuario_id = u.id
    WHERE 
        p.estado = 1
        AND u.fecha_vencimiento >= CURDATE()
    GROUP BY p.id, c.id
    LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$publicidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener el total de publicaciones para calcular las páginas
$totalSQL = "SELECT COUNT(*) FROM publicidades p
    LEFT JOIN usuarios u ON p.usuario_id = u.id
    WHERE p.estado = 1 AND u.fecha_vencimiento >= CURDATE()";
$totalStmt = $pdo->query($totalSQL);
$total = $totalStmt->fetchColumn();
$totalPages = ceil($total / $limit);



// Inicializar variables de filtros
$filtroTitulo = isset($_GET['titulo']) ? $_GET['titulo'] : '';
$filtroCategoria = isset($_GET['categoria']) ? $_GET['categoria'] : '';

// Consulta SQL con filtros dinámicos
$sql = "
    SELECT 
        p.id AS publicidad_id, 
        p.titulo, 
        p.imagen_logotipo, 
        ub.latitud AS ubicacion_latitud, 
        ub.longitud AS ubicacion_longitud,
        u.id AS usuario_id, 
        u.fecha_vencimiento, 
        ub.enlace_google_maps,
        c.nombre AS categoria_nombre
    FROM publicidades p 
    LEFT JOIN usuarios u ON p.usuario_id = u.id
    LEFT JOIN ubicaciones ub ON p.id = ub.publicidad_id
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.estado = 1
    AND u.estado = 'activo'
    AND u.fecha_vencimiento >= CURDATE()
    AND ub.latitud IS NOT NULL
    AND ub.longitud IS NOT NULL";

// Agregar filtros dinámicamente (insensible a mayúsculas/minúsculas)
if (!empty($filtroTitulo)) {
    $sql .= " AND LOWER(p.titulo) LIKE LOWER(:titulo)";
}
if (!empty($filtroCategoria)) {
    $sql .= " AND LOWER(c.nombre) LIKE LOWER(:categoria)";
}

// Preparar la consulta
$stmt = $pdo->prepare($sql);

// Pasar parámetros de filtros si existen
$params = [];
if (!empty($filtroTitulo)) {
    $params[':titulo'] = "%$filtroTitulo%";
}
if (!empty($filtroCategoria)) {
    $params[':categoria'] = "%$filtroCategoria%";
}

// Ejecutar la consulta
$stmt->execute($params);
$publicidades_mapa = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Verificar si se encontraron publicidades
// if (empty($publicidades_mapa)) {
//     echo "<p>No se encontraron publicidades con los filtros aplicados.</p>";
// }
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>Directorio BO</title>


    <!-- CSS FILES -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200;0,400;0,600;0,700;1,200;1,700&display=swap"
        rel="stylesheet">
    <!-- CDN de Font Awesome CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <!-- CDN de Font Awesome JS (si necesitas usar algunos iconos interactivos, como los de animación) -->


    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">


    <link href="css/vegas.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link href="css/tooplate-barista.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    <!-- Swiper JS -->



    <style>
        /*  */

        /*  */
        /* Estilos Card */
        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
        }

        .card .image-container {
            width: 100%;
            max-width: 200px;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            border: 2px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            margin: auto;
        }

        .card img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .card h5 {
            text-align: center;
        }

        .btn-ver-detalles {
            align-self: center;
            width: 100%;
        }

        /* Ajustes para vista vertical */
        .vertical .card {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        /* Asegurar alturas iguales para las tarjetas en modo vertical */
        .card-item {
            display: flex;
            flex-direction: column;
        }




        /* Estilos del mapa */
        #contenedor-del-mapa {
            width: 100%;
            height: 400px;
            border-radius: 10px;
            margin-top: 20px;
        }

        /* Estilo para el marcador personalizado (simula un pin de ubicación) */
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
        }

        #mi-card {
            /* Aplicar el degradado como fondo */
            background: linear-gradient(145deg, rgb(114, 2, 25), #ff0a0a);
            border-radius: 10px;
            /* Otros estilos */

            /* solo para asegurar que el contenido no quede pegado a los bordes */
            color: white;
            /* texto blanco para mayor contraste */
        }

        .texto_negro {
            background: linear-gradient(145deg, rgb(114, 2, 25), #ff0a0a);
            -webkit-background-clip: text;
            /* Para que el fondo se aplique solo al texto */
            background-clip: text;
            /* Para navegadores no-webkit */
            color: transparent;
            /* Hacemos que el texto sea transparente para que se vea el fondo */
        }

        /* KARUSEL DE IMAGENES DESTACADAS */
        .swiper {
            width: 80%;
            max-width: 1200px;
            height: auto;
            margin: 20px auto;
            padding-bottom: 30px;
        }

        /* Estilo para cada diapositiva */
        .swiper-slide {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f9f9f9;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .swiper-slide:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Imagen dentro de la diapositiva */
        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .swiper-slide img:hover {
            transform: scale(1.08);
        }

        /* Superposición del título */
        .swiper-slide .title-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px;
            background-color: rgba(0, 0, 0, 0.75);
            /* Fondo más oscuro */
            color: white;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: opacity 0.4s ease;
            opacity: 0;
            z-index: 1;
        }

        .swiper-slide:hover .title-overlay {
            opacity: 1;
        }

        /* Enlaces dentro del carrusel */
        .swiper-slide a {
            text-decoration: none;
            color: inherit;
        }

        /* Paginación */
        .swiper-pagination {
            bottom: 10px !important;
        }

        /* Botones de navegación */
        .swiper-button-next,
        .swiper-button-prev {
            color: #444;
            transition: color 0.3s ease;
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            color: #007bff;
        }

        /* Responsividad */
        @media (max-width: 768px) {
            .swiper {
                width: 90%;
            }

            .swiper-slide .title-overlay {
                font-size: 14px;
                padding: 10px;
            }
        }


        /* ----------- */
        /* Retablecer Mapa */
        .btn-refresh {
            background-color: #f1f1f1;
            border: 1px solid #ccc;
            color: #555;
            padding: 5px 15px;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-refresh i {
            margin-right: 5px;
        }

        @media (max-width: 768px) {
            .card {
                flex-direction: column;
                /* Columna para pantallas pequeñas */
                align-items: stretch;
                /* Estirar contenido */
            }

            .card .image-container {
                margin-bottom: 15px;
                /* Separar imagen del contenido */
                width: 100%;
                /* Ajustar imagen al ancho disponible */
                height: auto;
                /* Mantener proporciones */
            }

            .card .btn {
                width: 100%;
                /* Botón de ancho completo */
            }
        }

        /* @media (min-width: 769px) {
            .card .btn {
                width: auto;
                /* Botón ajustado a su contenido en pantallas grandes */


        #contenedor-del-mapa {
            max-height: 400px;
            /* Altura máxima del mapa */
            min-height: 200px;
            /* Altura mínima para dispositivos pequeños */
        }

        @media (max-width: 768px) {
            #contenedor-del-mapa {
                height: 300px;
                /* Ajusta la altura del mapa para dispositivos móviles */
            }
        }
    </style>
</head>

<body>


    <main>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="index.php">
                    <img src="images/LOGOdirectorio1.png" class="navbar-brand-image" alt="Barista Cafe Template">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-lg-auto">
                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="index.php">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="Nosotros.php">Nosotros</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="Contactos.php">Contactanos</a>
                        </li>
                    </ul>
                    <?php
                    if (isset($_SESSION['user_id'])):
                        // Obtener el ID del usuario desde la sesión
                        $userId = $_SESSION['user_id'];

                        // Consulta para obtener el estado y la fecha de vencimiento del usuario
                        $query = "SELECT estado, fecha_vencimiento FROM usuarios WHERE id = :user_id";
                        $stmt = $pdo->prepare($query);
                        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
                        $stmt->execute();
                        $user = $stmt->fetch(PDO::FETCH_ASSOC);

                        // Verifica si el usuario es activo y su fecha de vencimiento es futura
                        if ($user && $user['estado'] === 'activo' && strtotime($user['fecha_vencimiento']) > time()):
                    ?>
                            <div class="dropdown ms-lg-3 text-white">
                                <button class="btn custom-btn custom-border-btn dropdown-toggle d-flex align-items-center"
                                    type="button" id="userDropdown" data-bs-toggle="collapse" data-bs-target="#dropdownMenu"
                                    aria-expanded="false" aria-controls="dropdownMenu">
                                    <i class="bi bi-person me-2"></i>
                                    <?= htmlspecialchars($_SESSION['nombre_usuario']); ?>
                                </button>
                                <div class="collapse" id="dropdownMenu">
                                    <ul class="list-group ">
                                        <li><a class="dropdown-item text-white fw-bold" href="MisServicios.php?user_id=<?= $_SESSION['user_id']; ?>">
                                                <i class="bi bi-gear"></i> Mis servicios
                                            </a></li>
                                        <li><a class="dropdown-item text-white fw-bold" href="MisTarjetas.php?user_id=<?= $_SESSION['user_id']; ?>">
                                                <i class="bi bi-gear"></i> Mis Tarjetas
                                            </a></li>
                                        <li><a class="dropdown-item text-white fw-bold" href="AgregarServicio.php?usuario_id=<?= $_SESSION['user_id']; ?>">
                                                <i class="bi bi-plus-circle"></i> Agregar servicio
                                            </a></li>
                                        <li><a class="dropdown-item text-white fw-bold" href="TarjetaDigital.php?user_id=<?= $_SESSION['user_id']; ?>">
                                                <i class="bi bi-plus-circle"></i> Crear Tarjeta Digital
                                            </a></li>
                                        <li><a class="dropdown-item text-white fw-bold" href="MiPerfil.php?user_id=<?= $_SESSION['user_id']; ?>">
                                                <i class="bi bi-person"></i> Mi perfil
                                            </a></li>
                                        <li><a class="dropdown-item text-white fw-bold" href="RenovacionPlan.php?user_id=<?= $_SESSION['user_id']; ?>">
                                                <i class="bi bi-arrow-up-circle"></i> Mejorar plan
                                            </a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-white fw-bold" href="Cerrar_Sesion.php"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
                                    </ul>
                                </div>
                            </div>

                        <?php else: ?>
                            <!-- Botones para usuarios no autenticados -->
                            <div class="ms-lg-3">
                                <a class="btn custom-btn custom-border-btn" href="IniciarSesión.php">Iniciar Sesión</a>
                            </div>
                            <div class="ms-lg-3">
                                <a class="btn custom-btn custom-border-btn" href="Registrarse.php">Registrarse</a>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Botones para usuarios no autenticados -->
                        <div class="ms-lg-3">
                            <a class="btn custom-btn custom-border-btn" href="IniciarSesión.php">Iniciar Sesión</a>
                        </div>
                        <div class="ms-lg-3">
                            <a class="btn custom-btn custom-border-btn" href="Registrarse.php">Registrarse</a>
                        </div>
                    <?php endif; ?>



                </div>
            </div>
        </nav>

        <section class="hero-section d-flex justify-content-center align-items-center" id="section_1 ">

            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-6 col-12 mx-auto">
                        <em class="small-text text-white">Bienvenido a directoriobo.com</em>

                        <h1>Encuentra tu siguiente servicio en Directoriobo</h1>

                        <p class="text-white mb-4 pb-lg-2">
                            tu <em>sitio favorito</em> para publicaciones de servicios diarios.
                        </p>
                    </div>

                </div>
            </div>

            <div class="hero-slides"></div>
        </section>
        <!-- Sección de Publicidades -->
        <section class="publicidades-section ">
            <div class="container mt-5">
                <h2 class="texto_negro text-center my-4 mb-5 ">Explora y Selecciona tus Servicios Ideales</h2>


                <!-- CARRUSEL DE SERVICIOS DESTACADOS -->
                <div class="row">
                    <?php
                    try {
                        // Consulta para obtener publicidades destacadas
                        $query = "SELECT id, imagen_logotipo, titulo 
                  FROM publicidades 
                  WHERE es_destacado = 1 AND estado = 1";
                        $stmt = $pdo->prepare($query);
                        $stmt->execute();

                        if ($stmt->rowCount() > 0) {
                    ?>
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    <?php
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        $imagenLogotipo = $row['imagen_logotipo'];
                                        $paginaId = $row['id'];
                                        $titulo = $row['titulo'];
                                    ?>
                                        <div class="swiper-slide">
                                            <a href="PaginaVisualizacionCliente.php?id=<?php echo $paginaId; ?>" target="_blank" title="<?= htmlspecialchars($titulo) ?>">
                                                <img src="<?= htmlspecialchars($imagenLogotipo) ?>" alt="<?= htmlspecialchars($titulo) ?>" class="img-fluid">
                                                <div class="title-overlay text-center"><?= htmlspecialchars($titulo) ?></div>
                                            </a>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <!-- Controles de navegación -->
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                                <!-- Indicadores -->
                                <div class="swiper-pagination"></div>
                            </div>
                    <?php
                        } else {
                            echo "<p>No hay publicidades destacadas disponibles.</p>";
                        }
                    } catch (PDOException $e) {
                        echo "Error al obtener los datos: " . $e->getMessage();
                    }
                    ?>
                </div>

                <!-- Servicios Publicados -->
                <!-- Botones para cambiar disposición -->
                <div class="d-flex justify-content-end my-3">
                    <button id="btn-horizontal" class="btn btn-outline-primary me-2">
                        <i class="bi bi-layout-text-sidebar-reverse"></i> Horizontal
                    </button>
                    <button id="btn-vertical" class="btn btn-outline-primary">
                        <i class="bi bi-layout-text-sidebar"></i> Vertical
                    </button>
                </div>

                <!--SERVICIOS PUBLICADOS-->
                <div class="container">
                    <div class="row mt-5" id="cards-container">
                        <?php foreach ($publicidades as $publicidad): ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12 mb-4 card-item">
                                <div class="card p-3">
                                    <!-- Contenedor de Imagen -->
                                    <div class="image-container">
                                        <img
                                            src="<?php echo file_exists($publicidad['imagen_url'])
                                                        ? htmlspecialchars($publicidad['imagen_url'])
                                                        : 'images/default-placeholder.png'; ?>"
                                            alt="Imagen de publicidad">
                                    </div>

                                    <!-- Contenido -->
                                    <div class="flex-grow-1 mt-3">
                                        <!-- Título -->
                                        <h5 class="mb-1 fw-bold">
                                            <?php echo htmlspecialchars($publicidad['titulo']); ?>
                                        </h5>

                                        <!-- Categoría -->
                                        <span class="text-danger fw-bold d-block text-center">
                                            <?php echo !empty($publicidad['categoria']) ? htmlspecialchars($publicidad['categoria']) : 'Sin categoría'; ?>
                                        </span>

                                        <!-- Calificación -->
                                        <p class="mb-1 text-warning fw-bold text-center rating-container" id="rating-container-<?php echo $publicidad['id']; ?>">
                                            <?php
                                            $estrellas = round($publicidad['calificacion_promedio'], 2);
                                            echo str_repeat('<span class="star">★</span>', floor($estrellas)) .
                                                str_repeat('<span class="star">☆</span>', 5 - floor($estrellas));
                                            ?>
                                            <span class="fw-bold rating-value" id="rating-value-<?php echo $publicidad['id']; ?>"><?php echo $estrellas; ?></span>
                                        </p>


                                        <!-- Dirección -->
                                        <p class="mb-1 small text-black text-center">
                                            <i class="bi bi-geo-alt"></i>
                                            <?php echo htmlspecialchars($publicidad['direccion']); ?>
                                        </p>

                                        <!-- Teléfonos -->
                                        <p class="mb-1 small text-black text-center">
                                            <i class="bi bi-telephone"></i>
                                            <?php echo htmlspecialchars($publicidad['telefono_1']); ?>
                                            <?php if (!empty($publicidad['telefono_2'])): ?>
                                                /
                                                <?php echo htmlspecialchars($publicidad['telefono_2']); ?>
                                            <?php endif; ?>
                                        </p>

                                        <!-- WhatsApp -->
                                        <p class="mb-0 small text-center">
                                            <i class="bi bi-whatsapp text-success"></i>
                                            <?php
                                            $whatsapp_numeros = json_decode($publicidad['whatsapp'], true);
                                            if (!empty($whatsapp_numeros)) {
                                                foreach ($whatsapp_numeros as $numero) {
                                                    $numero = preg_replace('/[^0-9]/', '', $numero);
                                                    if (strlen($numero) >= 10) {
                                                        $numero_mostrado = substr($numero, 3);
                                                        echo '<a href="https://wa.me/' . htmlspecialchars($numero) . '" class="text-success text-decoration-none fw-bold" target="_blank">';
                                                        echo htmlspecialchars($numero_mostrado);
                                                        echo '</a> ';
                                                    }
                                                }
                                            } else {
                                                echo '<span class="text-danger">No disponible</span>';
                                            }
                                            ?>
                                        </p>
                                    </div>

                                    <!-- Botón "Ver Detalles" -->
                                    <div class="mt-3">
                                        <a href="PaginaVisualizacionCliente.php?id=<?php echo $publicidad['id']; ?>" class="btn btn-primary btn-sm btn-ver-detalles">
                                            Ver Detalles
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Paginación -->
                <div class="drts-view-entities-footer mt-5">
                    <nav aria-label="Paginación" class="d-flex justify-content-center">
                        <ul class="pagination pagination-rounded pagination-lg shadow-sm">
                            <!-- Botón de Anterior -->
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a href="?page=<?php echo $page - 1; ?>" class="page-link rounded-circle border-0 bg-primary text-white" aria-label="Anterior">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled">
                                    <a href="#" class="page-link rounded-circle border-0 bg-light text-muted" aria-label="Anterior">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <!-- Páginas numéricas -->
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'bg-primary text-white' : 'bg-light text-dark'; ?> border-0 rounded-circle">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <!-- Botón de Siguiente -->
                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a href="?page=<?php echo $page + 1; ?>" class="page-link rounded-circle border-0 bg-primary text-white" aria-label="Siguiente">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled">
                                    <a href="#" class="page-link rounded-circle border-0 bg-light text-muted" aria-label="Siguiente">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </section>
        <!-- Sección de Servicios de Ubicacion -->
        <div class="row mt-5">
            <div class="card p-4 mb-4">
                <h2 class="texto_negro text-center mb-4 mt-4">Ubicación de los servicios publicados</h2>
                <div class="row">
                    <div class="row justify-content-center ">
                        <div class="col-md-8">
                            <div id="mi-card" class="card shadow-sm p-4 mb-4 ">
                                <h5 class="card-title text-center mb-4 text-white">Buscar servicios por:</h5>
                                <form method="GET" action="" id="busqueda-form">
                                    <div class="mb-3">
                                        <label for="titulo" class="form-label">Título de la Empresa</label>
                                        <input
                                            type="text"
                                            id="titulo"
                                            name="titulo"
                                            class="form-control"
                                            placeholder="Ingrese el título o nombre de la empresa"
                                            value="<?php echo htmlspecialchars($filtroTitulo); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="categoria" class="form-label">Categoría</label>
                                        <input
                                            type="text"
                                            id="categoria"
                                            name="categoria"
                                            class="form-control"
                                            placeholder="Ingrese la categoría"
                                            value="<?php echo htmlspecialchars($filtroCategoria); ?>">
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary w-50">
                                            <i class="bi bi-search"></i> Buscar
                                        </button>
                                    </div>
                                </form>
                                <!-- Botón de restablecer filtros -->
                                <div class="text-center mt-3">
                                    <button id="restablecerBtn" class="btn-refresh">
                                        <i class="bi bi-arrow-clockwise"></i> Restablecer Mapa
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="mi-card" class="card bg-dark text-white">
                    <div class="card-body">
                        <p class="card-text text-center text-white">Visualiza las ubicaciones de los servicios publicados en el mapa interactivo.</p>
                        <!-- Contenedor para el mapa -->
                        <div id="contenedor-del-mapa" class="w-100 rounded" style="height: 400px;" aria-label="Mapa interactivo de las ubicaciones"></div>
                    </div>
                </div>

            </div>
        </div>

        <!-- fin de Servicios de Ubicacion -->
        <footer class="site-footer">
            <div class="container">
                <div class="row">

                    <div class="col-lg-4 col-12 me-auto">
                        <em class="text-white d-block mb-4">"¿Dónde encontrarnos?</em>

                        <strong class="text-white">
                            <i class="bi-geo-alt me-2"></i>
                            Calle Antezana N°847 entre Oruro y La Paz, Edif. TORRE ATLANTA, piso 1, Of. 5, Cochabamba,
                            Bolivia, Cochabamba, Bolivia
                        </strong>

                        <ul class="social-icon mt-4">
                            <li class="social-icon-item">
                                <a href="https://www.facebook.com/directoriobo/" target="_new" class="social-icon-link bi-facebook">
                                </a>
                            </li>

                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-twitter">
                                </a>
                            </li>

                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-whatsapp">
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-12 mt-4 mb-3 mt-lg-0 mb-lg-0">
                        <em class="text-white d-block mb-4">Contacto</em>

                        <p class="d-flex mb-1">
                            <strong class="me-2">Teléfono:</strong>
                            <a href="tel: 305-240-9671" class="site-footer-link">
                                591 – 64856345
                            </a>
                        </p>

                        <p class="d-flex">
                            <strong class="me-2">Email:</strong>

                            <a href="mailto:info@yourgmail.com" class="site-footer-link">
                                info@directoriobo.com
                            </a>
                        </p>
                    </div>


                    <div class="col-lg-5 col-12">
                        <em class="text-white d-block mb-4">Horario de Apertura.</em>

                        <ul class="opening-hours-list">
                            <li class="d-flex">
                                Lunes - Viernes
                                <span class="underline"></span>

                                <strong>8:30 - 18:30</strong>
                            </li>

                            <li class="d-flex">
                                Sabado
                                <span class="underline"></span>

                                <strong>Closed</strong>
                            </li>

                            <li class="d-flex">
                                Domingo
                                <span class="underline"></span>

                                <strong>Closed</strong>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-8 col-12 mt-4">
                        <p class="copyright-text mb-0">Copyright © 2024 | Powered by


                            <a rel="sponsored" href="https://directoriobo.com/" target="_blank"
                                class="fw-bold text-white">directoriobo.com</a>
                        </p>
                    </div>
                </div>
        </footer>
    </main>

    <!-- JAVASCRIPT FILES -->
    <script>
        // Obtener el botón y el menú desplegable
        const userDropdownButton = document.getElementById('userDropdown');
        const dropdownMenu = document.getElementById('dropdownMenu');

        // Añadir un evento de clic al botón
        userDropdownButton.addEventListener('click', function() {
            // Verificar si el menú está visible
            if (dropdownMenu.style.display === 'block') {
                // Si está visible, ocultarlo
                dropdownMenu.style.display = 'none';
            } else {
                // Si está oculto, mostrarlo
                dropdownMenu.style.display = 'block';
            }
        });
    </script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.getElementById('restablecerBtn').addEventListener('click', function() {
            // Eliminar los parámetros de la URL (filtros)
            const url = new URL(window.location.href);
            url.searchParams.delete('titulo');
            url.searchParams.delete('categoria');

            // Redirigir a la misma página sin los parámetros
            window.location.href = url.toString();

            // Desplazar al mapa después de la recarga de la página
            // Esto solo sucederá si el usuario hace clic en el botón "Restablecer Mapa"
            localStorage.setItem('scrollToMap', 'true');
        });

        // Usar un evento para hacer scroll hacia la sección del mapa
        window.addEventListener('load', function() {
            // Verificar si la página fue recargada desde el botón "Restablecer Mapa"
            if (localStorage.getItem('scrollToMap') === 'true') {
                const mapa = document.getElementById('contenedor-del-mapa');
                if (mapa) {
                    mapa.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
                // Eliminar la marca después de desplazar
                localStorage.removeItem('scrollToMap');
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inicializar el mapa
            var map = L.map('contenedor-del-mapa').setView([-17.3936, -66.1570], 10);

            // Agregar capa base
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Obtener las publicidades filtradas
            var publicidades_mapa = <?php echo json_encode($publicidades_mapa); ?>;

            // Agregar marcadores al mapa
            publicidades_mapa.forEach(function(publicidad) {
                var latitud = publicidad.ubicacion_latitud;
                var longitud = publicidad.ubicacion_longitud;
                var imagenLogotipo = publicidad.imagen_logotipo;

                var customIcon = L.divIcon({
                    html: `<img src="${imagenLogotipo}" alt="Logotipo" style="width:40px; height:40px; border-radius:50%;">`,
                    className: 'custom-marker',
                    iconSize: [50, 50]
                });

                L.marker([latitud, longitud], {
                        icon: customIcon
                    })
                    .addTo(map)
                    .bindPopup(`
                <div style="text-align: center;">
                <strong><a href="https://www.google.com/maps?q=${latitud},${longitud}" target="_blank"><h6 class="text-center text-danger">${publicidad.titulo}</h6></a></strong>
                <p style="color: black; font-size: 12px;">Categoría: ${publicidad.categoria_nombre}</p>
                </div>
            `);
            });

            // Control de scroll al mapa
            if (localStorage.getItem('scrollToMap') === 'true') {
                document.querySelector('#contenedor-del-mapa').scrollIntoView({
                    behavior: 'smooth'
                });
                localStorage.removeItem('scrollToMap');
            }

            // Validar campos del formulario antes de enviar
            document.querySelector('#busqueda-form').addEventListener('submit', function(event) {
                const tituloInput = document.querySelector('#titulo').value.trim();
                const categoriaInput = document.querySelector('#categoria').value.trim();

                if (!tituloInput && !categoriaInput) {
                    event.preventDefault();
                    alert('Por favor, ingrese al menos un filtro para realizar la búsqueda.');
                    return;
                }

                // Almacenar estado para scroll
                localStorage.setItem('scrollToMap', 'true');
            });
        });
    </script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const swiper = new Swiper('.mySwiper', {
                slidesPerView: 1,
                spaceBetween: 10,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 30,
                    },
                    1024: {
                        slidesPerView: 4,
                        spaceBetween: 40,
                    },
                },
            });
        });
    </script>

    <script>
        document.querySelectorAll('.rating-container').forEach(container => {
            const stars = container.querySelectorAll('.star');
            const ratingValue = container.querySelector('.rating-value');
            let currentRating = parseInt(ratingValue.textContent); // Convertimos a número entero

            stars.forEach((star, index) => {
                const starIndex = index + 1; // Índices de las estrellas (1 a 5)

                // Evento al pasar el mouse (hover)
                star.addEventListener('mouseover', () => {
                    updateStars(container, starIndex);
                });

                // Evento al salir del hover
                star.addEventListener('mouseout', () => {
                    updateStars(container, currentRating);
                });

                // Evento al hacer clic
                star.addEventListener('click', () => {
                    currentRating = starIndex;
                    ratingValue.textContent = currentRating; // Mostramos el número entero
                    updateStars(container, currentRating);

                    // Aquí puedes enviar el valor actualizado al servidor (opcional)
                    // fetch('/ruta/guardar-calificacion', { method: 'POST', body: JSON.stringify({ id: container.id, rating: currentRating }) });
                });
            });

            function updateStars(container, rating) {
                const stars = container.querySelectorAll('.star');
                stars.forEach((star, index) => {
                    star.textContent = index < rating ? '★' : '☆';
                });
            }
        });
    </script>
    <script>
        const btnHorizontal = document.getElementById('btn-horizontal');
        const btnVertical = document.getElementById('btn-vertical');
        const cardsContainer = document.getElementById('cards-container');

        // Asegurarse de que la disposición inicial sea vertical
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.card-item');
            cards.forEach(card => card.classList.add('col-lg-4', 'col-md-6')); // Disposición vertical
            cards.forEach(card => card.classList.remove('col-lg-12')); // Remover clase horizontal
        });

        // Cambiar a disposición horizontal
        btnHorizontal.addEventListener('click', () => {
            const cards = document.querySelectorAll('.card-item');
            cards.forEach(card => card.classList.add('col-lg-12')); // Disposición horizontal
            cards.forEach(card => card.classList.remove('col-lg-4', 'col-md-6')); // Remover clases de vertical
        });

        // Cambiar a disposición vertical
        btnVertical.addEventListener('click', () => {
            const cards = document.querySelectorAll('.card-item');
            cards.forEach(card => card.classList.add('col-lg-4', 'col-md-6')); // Disposición vertical
            cards.forEach(card => card.classList.remove('col-lg-12')); // Remover clase horizontal
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/click-scroll.js"></script>
    <script src="js/vegas.min.js"></script>
    <script src="js/custom.js"></script>

</body>

</html>