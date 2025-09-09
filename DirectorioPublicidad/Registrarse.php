<?php
session_start();
// Recuperar los mensajes de éxito y error de la sesión
$success_message = $_SESSION['success'] ?? null;
$error_message = $_SESSION['error'] ?? null;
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
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200;0,400;0,600;0,700;1,200;1,700&display=swap"
        rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">

    <link href="css/vegas.min.css" rel="stylesheet">

    <link href="css/tooplate-barista.css" rel="stylesheet">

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
        <section class="booking-section section-padding">

            <div class="container">
                <div class="row">
                    <div class="col-lg-10 col-12 mx-auto">
                        <div class="booking-form-wrap">
                            <div class="row">

                                <!-- Formulario -->
                                <form class="custom-form booking-form" action="RegistrarseLogic.php" method="post" role="form">
                                    <div class="text-center mb-4 pb-lg-2">
                                        <em class="text-white">Bienvenidos a</em>
                                        <h2 class="text-white">Registro de Usuario</h2>
                                    </div>
                                    <!-- Mensajes dinámicos de error/success -->
                                    <div id="alert-container">
                                        <?php if (isset($_SESSION['error'])): ?>
                                            <div class="alert alert-danger text-center">
                                                <?= htmlspecialchars($_SESSION['error']); ?>
                                                <?php unset($_SESSION['error']); ?>
                                            </div>
                                        <?php elseif (isset($_SESSION['success'])): ?>
                                            <div class="alert alert-success text-center">
                                                <?= htmlspecialchars($_SESSION['success']); ?>
                                                <?php unset($_SESSION['success']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="booking-form-body">
                                        <div class="row">
                                            <div class="col-lg-6 col-12">
                                                <label for="nombre_completo" class="form-label">Nombre Completo</label>
                                                <input type="text" name="nombre_completo" id="nombre_completo" class="form-control"
                                                    placeholder="Juan Guarnizo Rios" required>
                                            </div>
                                            <div class="col-lg-6 col-12">
                                                <label for="nombre_usuario" class="form-label">Nombre de Usuario</label>
                                                <input type="text" name="nombre_usuario" id="nombre_usuario" class="form-control"
                                                    placeholder="Juan123" required>
                                            </div>
                                            <div class="col-lg-6 col-12">
                                                <label for="email" class="form-label">Correo Electrónico Empresarial</label>
                                                <input type="email" name="email" id="email" class="form-control" placeholder="juan@gmail.com"
                                                    required>
                                            </div>
                                            <div class="col-lg-6 col-12">
                                                <label for="contrasena" class="form-label">Contraseña</label>
                                                <input type="password" name="contrasena" id="contrasena" class="form-control"
                                                    placeholder="********" required>
                                            </div>
                                            <div class="col-lg-6 col-12">
                                                <label for="confirmar_contrasena" class="form-label">Confirmar Contraseña</label>
                                                <input type="password" name="confirmar_contrasena" id="confirmar_contrasena" class="form-control"
                                                    placeholder="********" required>
                                            </div>
                                            <div class="col-lg-6 col-12">
                                                <label for="numero_contacto" class="form-label">Número de Contacto</label>
                                                <input type="tel" name="numero_contacto" id="numero_contacto" class="form-control"
                                                    placeholder="+59112345678" maxlength="15">
                                            </div>
                                            <div class="col-lg-4 col-md-10 col-8 mx-auto mt-2">
                                                <button type="submit" class="form-control">Registrarse</button>
                                            </div>

                                            <!-- Mensajes de éxito y error -->


                                            <p class="text-white mt-3 text-center">
                                                ¿Ya tienes una cuenta? <a href="IniciarSesión.php" class="text-info">Inicia sesión aquí.</a>
                                            </p>
                                        </div>
                                    </div>
                                </form>

                                <!--  -->
                            </div>
                        </div>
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
    <script src="js/registro.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/click-scroll.js"></script>
    <script src="js/vegas.min.js"></script>
    <script src="js/custom.js"></script>

</body>

</html>