<?php
// Incluir la lógica de procesamiento del formulario
include 'ContactosLogic.php';
?>
<?php
session_start();
?>


<?php
include('Conexion.php');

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
        COALESCE(AVG(cal.estrellas), 0) AS calificacion_promedio -- Promedio de calificaciones
    FROM publicidades p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    LEFT JOIN calificaciones cal ON cal.publicidad_id = p.id
    LEFT JOIN usuarios u ON p.usuario_id = u.id
    WHERE 
        p.estado = 1 -- Filtrar solo publicidades activas
        AND u.fecha_vencimiento >= CURDATE() -- Solo usuarios con planes vigentes
    GROUP BY p.id, c.id;";


$stmt = $pdo->query($sql);
$publicidades = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">

    <link href="css/vegas.min.css" rel="stylesheet">

    <link href="css/tooplate-barista.css" rel="stylesheet">
    <style>
        .card {
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card p {
            margin: 0;
        }

        .card h5 {
            margin-bottom: 5px;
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
        <section class="contact-section section-padding">
            <div class="container">
                <div id="mi-row" class="row">
                    <!-- Sección de Información de Contacto -->
                    <div class="col-lg-6 col-12">
                        <h3 class="text-white mb-3 ">Datos de Contacto</h3>
                        <p class="text-white"><strong>Dirección</strong></p>
                        <p class="text-white">Calle Antezana N°847 entre Oruro y La Paz, Edif. TORRE ATLANTA, piso 1,
                            Of. 5, Cochabamba, Bolivia, Cochabamba, Bolivia</p>

                        <hr class="my-4">

                        <h5 class="text-white">Envíanos un mensaje</h5>
                        <p class="text-white">A continuación, le indicamos cómo puede contactarnos si tiene alguna
                            pregunta o inquietud.</p>

                        <p class="text-white"><i class="fa fa-envelope"></i> info@directoriobo.com</p>
                        <p class="text-white"><i class="fa fa-phone"></i> 591 – 64856345</p>
                        <p class="text-white"><i class="fa fa-clock"></i> 08:30am – 12:30pm y 14:30pm – 18:30pm</p>
                    </div>

                    <!-- Formulario de Contacto -->
                    <div class="col-lg-6 col-12">
                        <form action="" method="post" class="custom-form contact-form" role="form">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre Completo <sup class="text-danger">*</sup></label>
                                <input type="text" name="name" id="name" class="form-control text-white"
                                    placeholder="Escribe tu nombre" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email <sup class="text-danger">*</sup></label>
                                <input type="email" name="email" id="email" class="form-control text-white"
                                    placeholder="Escribe tu email" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Número Telefónico <sup class="text-danger">*</sup></label>
                                <input type="tel" name="phone" id="phone" class="form-control text-white"
                                    placeholder="Escribe tu número" required>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Comentario o Mensaje <sup class="text-danger">*</sup></label>
                                <textarea name="message" id="message" rows="4" class="form-control text-white"
                                    placeholder="Escribe tu mensaje" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Enviar</button>
                            <div class="mt-2">
                                <?php if (!empty($mensaje)) echo $mensaje; ?>
                            </div>
                            <!-- Mostrar mensaje aquí -->
                        </form>
                    </div>

                    <!-- Mapa -->

                    <div class="col-lg-12 col-12 mt-5">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3901.1962006372223!2d-77.03158268475768!3d-12.046373691439486!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105c8bf7f2b19f7%3A0x7dd0c0e3b8bc8d5f!2sPlaza%20de%20Armas%20de%20Lima!5e0!3m2!1ses!2spe!4v1617212243327!5m2!1ses!2spe"
                            width="100%" height="400" style="border:0; border-radius: 15px;" allowfullscreen=""
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                    </div>
                </div>

            </div>
        </section>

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
    <!-- JAVASCRIPT FILES -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/click-scroll.js"></script>
    <script src="js/vegas.min.js"></script>
    <script src="js/custom.js"></script>

</body>

</html>