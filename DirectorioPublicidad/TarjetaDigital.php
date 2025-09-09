<?php
include('TarjetaDigitalLogic.php');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Formulario para crear tarjetas digitales">
    <title>Crear Tarjeta Digital</title>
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

        .card {
            background: rgba(255, 10, 10, 0.8);
            color: #fff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2), 0 4px 30px rgba(255, 255, 255, 0.3);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: rgba(0, 0, 0, 0.3);
            font-weight: bold;
            text-align: center;
        }

        .btn-custom {
            background-color: #ff5722;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: #e64a19;
        }

        .alert {
            text-align: center;
        }

        .error-message {
            color: #ffcccb;
            font-size: 0.875rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container mt-5 mb-5">

        <h1 class="text-center text-white">Crear Tarjeta Digital</h1>
        <a href="index.php" class="btn btn-primary mb-3">
            <i class="bi bi-house"></i> Volver a la Página Principal
        </a>
        <!-- Mostrar mensajes de error o éxito -->
        <div id="alert-container">
            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger text-center">
                    <?php echo htmlspecialchars($_SESSION['error']); ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php elseif (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success text-center">
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="row">

            <form action="TarjetaDigitalLogic.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Registro de Datos del Servicio
                            </div>
                            <div class="card-body">



                                <div class="mb-3">
                                    <label for="nombre_completo">Nombre Completo:</label>
                                    <input type="text" id="nombre_completo" name="nombre_completo" class="form-control" required placeholder="Ingrese su nombre completo">
                                </div>
                                <div class="mb-3">
                                    <label for="cargo">Cargo:</label>
                                    <input type="text" id="cargo" name="cargo" class="form-control" required placeholder="Ingresa el Cargo que ocupa">
                                </div>
                                <div class="mb-3">
                                    <label for="descripcion">Descripción:</label>
                                    <textarea id="descripcion" name="descripcion" class="form-control" rows="5" placeholder="Describe tus ideales"></textarea>
                                </div>
                                <!-- WhatsApp -->
                                <div class="mb-3">
                                    <label for="whatsapp-container" class="form-label">Números de WhatsApp</label>
                                    <div id="whatsapp-container">
                                        <div class="whatsapp-item input-group mb-2">
                                            <input type="text" name="whatsapp[]" class="form-control" placeholder="Ejemplo: +591 70344060">
                                            <button type="button" class="btn btn-danger" onclick="eliminarCampoWhatsApp(this)">Eliminar</button>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-secondary" onclick="agregarCampoWhatsApp()">Agregar otro número</button>
                                </div>
                                <div class="mb-3">
                                    <label for="telefono_1">Teléfono 1:</label>
                                    <input type="text" id="telefono_1" name="telefono_1" class="form-control" required placeholder="Ingresa el teléfono principal">
                                </div>
                                <div class="mb-3">
                                    <label for="telefono_2">Teléfono 2:</label>
                                    <input type="text" id="telefono_2" name="telefono_2" class="form-control" placeholder="Ingresa un teléfono adicional">
                                </div>
                                <div class="mb-3">
                                    <label for="direccion">Dirección:</label>
                                    <input type="text" id="direccion" name="direccion" class="form-control" required placeholder="Ingresa la dirección">
                                </div>
                                <div class="mb-3">
                                    <label for="email_contacto">Email de Contacto:</label>
                                    <input type="email" id="email_contacto" name="email_contacto" class="form-control" required placeholder="Ingresa tu correo electrónico">
                                </div>


                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Información de Ubicación y Redes Sociales
                            </div>
                            <div class="card-body">
                                <!-- Mensaje de error -->
                                <?php if (isset($_GET['mensaje_contrasena'])): ?>
                                    <div class="alert alert-danger">
                                        <?= htmlspecialchars($_GET['mensaje_contrasena']); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="mb-3">
                                    <label for="google_maps" class="form-label">Enlaces a Ubicaciones de tu Empresa en Google Maps</label>
                                    <div id="ubicaciones-container">
                                        <div class="ubicacion-item input-group mb-2">
                                            <input type="url" name="google_maps[]" class="form-control" placeholder="Ejemplo: https://www.google.com/maps/@-17.3827259,-66.1572686,21z?">
                                            <button type="button" class="btn btn-danger" onclick="eliminarCampoUbicacion(this)">Eliminar</button>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-secondary" onclick="agregarCampoUbicacion()">Agregar otro enlace</button>
                                </div>
                                <!-- Redes sociales -->
                                <div class="mb-3">
                                    <label for="link_whatsapp" class="form-label">Enlace directo a WhatsApp (opcional)</label>
                                    <input type="url" id="link_whatsapp" name="link_whatsapp" class="form-control" placeholder="Ejemplo: https://api.whatsapp.com/send?phone=59110123002">
                                </div>
                                <div class="mb-3">
                                    <label for="link_facebook" class="form-label">Enlace directo a Facebook (opcional)</label>
                                    <input type="url" id="link_facebook" name="link_facebook" class="form-control" placeholder="Ejemplo: https://www.facebook.com/AhoraHistoriasyLeyendasdeBolivia">
                                </div>

                                <div class="mb-3">
                                    <label for="link_instagram" class="form-label">Enlace directo a Instagram (opcional)</label>
                                    <input type="url" id="link_instagram" name="link_instagram" class="form-control" placeholder="Ejemplo: https://www.instagram.com/ahorahistoriadebolivia">
                                </div>


                                <!-- Sitio web -->
                                <div class="mb-3">
                                    <label for="sitio_web" class="form-label">Enlace directo a tu Sitio Web (opcional)</label>
                                    <input type="url" id="sitio_web" name="sitio_web" class="form-control" placeholder="Ejemplo: https://ahorahistoriadebolivia.com">
                                </div>
                                <div class="card-header">
                                    Logotipo e Imágenes Complementarias
                                </div>

                                <!-- Imagen de logotipo -->
                                <div class="mb-3">
                                    <label for="imagen_logotipo" class="form-label">Logotipo</label>
                                    <input type="file" id="imagen_logotipo" name="imagen_logotipo" class="form-control" accept="image/*" onchange="validarProporcion(event, 'logotipo', true)">
                                    <small class="text-white" id="logotipo-error"></small>
                                </div>
                                <!-- imagen_perfil -->
                                <div class="mb-3">
                                    <label for="imagen_perfil" class="form-label">Imagen de perfil</label>
                                    <input type="file" id="imagen_perfil" name="imagen_perfil" class="form-control" accept="image/*" onchange="validarProporcion(event, 'perfil', true)">
                                    <small class="text-white" id="perfil-error"></small>
                                </div>
                                <!-- imagen_qr -->
                                <div class="mb-3">
                                    <label for="imagen_qr" class="form-label">Imagen QR</label>
                                    <input type="file" id="imagen_qr" name="imagen_qr" class="form-control" accept="image/*" onchange="validarProporcion(event, 'qr', true)">
                                    <small class="text-white" id="qr-error"></small>
                                </div>



                            </div>
                        </div>
                    </div>
                    <div class="form-actions text-center">
                        <button type="submit" name="agregar_tarjeta" class="btn btn-primary btn-lg ">Agregar Servicio</button>
                    </div>

            </form>
        </div>
    </div>
    <script>
        /**
         * Función para validar la proporción de las imágenes.
         * @param {Event} event - El evento de cambio en el input.
         * @param {string} tipo - El tipo de imagen ('logotipo', 'portada', 'destacada').
         * @param {boolean} esCuadrada - Si la imagen debe ser cuadrada (true) o rectangular (false).
         */
        function validarProporcion(event, tipo, esCuadrada) {
            const archivo = event.target.files[0];
            const mensajeError = document.getElementById(`${tipo}-error`);

            if (archivo) {
                const img = new Image();
                img.src = URL.createObjectURL(archivo);
                const pesoMaximo = 500 * 1024; // 500 KB en bytes

                img.onload = function() {
                    const esCuadradaImagen = img.width === img.height;
                    if (archivo.size > pesoMaximo) {
                        mensajeError.textContent = "La imagen no debe exceder los 500 KB.";
                        event.target.value = ''; // Limpiar el campo de archivo
                    } else if (esCuadrada && !esCuadradaImagen) {
                        mensajeError.textContent = "La imagen debe ser cuadrada y medir entre 250x250 y 1000x1000 píxeles.";
                        event.target.value = ''; // Limpiar el campo de archivo
                    } else if (!esCuadrada && esCuadradaImagen) {
                        mensajeError.textContent = "La imagen debe ser rectangular y medir entre 1000x500  y 1300x700 píxeles.";
                        event.target.value = ''; // Limpiar el campo de archivo
                    } else {
                        mensajeError.textContent = ''; // Limpiar mensajes de error
                    }
                };
            }
        }
    </script>
    <script>
        function agregarCampoWhatsApp() {
            // Crear el contenedor del nuevo campo
            const nuevoContenedor = document.createElement('div');
            nuevoContenedor.className = 'whatsapp-item input-group mb-2';

            // Crear el nuevo campo de entrada para WhatsApp
            const nuevoCampo = document.createElement('input');
            nuevoCampo.type = 'text';
            nuevoCampo.name = 'whatsapp[]';
            nuevoCampo.className = 'form-control';
            nuevoCampo.placeholder = 'Ingresa un número de WhatsApp';

            // Crear el botón de eliminar
            const botonEliminar = document.createElement('button');
            botonEliminar.type = 'button';
            botonEliminar.className = 'btn btn-danger';
            botonEliminar.textContent = 'Eliminar';
            botonEliminar.onclick = function() {
                eliminarCampoWhatsApp(botonEliminar);
            };

            // Agregar el campo y el botón al contenedor
            nuevoContenedor.appendChild(nuevoCampo);
            nuevoContenedor.appendChild(botonEliminar);

            // Agregar el contenedor al principal
            const contenedor = document.getElementById('whatsapp-container');
            contenedor.appendChild(nuevoContenedor);
        }

        function eliminarCampoWhatsApp(boton) {
            // Eliminar el contenedor del campo correspondiente
            const contenedor = boton.parentElement;
            contenedor.remove();
        }
    </script>
    <script>
        function agregarCampoUbicacion() {
            // Crear un nuevo contenedor para la ubicación
            const nuevoContenedor = document.createElement('div');
            nuevoContenedor.className = 'ubicacion-item input-group mb-2';

            // Crear el campo de entrada para el enlace de Google Maps
            const nuevoCampo = document.createElement('input');
            nuevoCampo.type = 'url';
            nuevoCampo.name = 'google_maps[]';
            nuevoCampo.className = 'form-control';
            nuevoCampo.placeholder = 'Ingresa el enlace de Google Maps';

            // Crear el botón de eliminar
            const botonEliminar = document.createElement('button');
            botonEliminar.type = 'button';
            botonEliminar.className = 'btn btn-danger';
            botonEliminar.textContent = 'Eliminar';
            botonEliminar.onclick = function() {
                eliminarCampoUbicacion(botonEliminar);
            };

            // Agregar el campo y el botón al contenedor
            nuevoContenedor.appendChild(nuevoCampo);
            nuevoContenedor.appendChild(botonEliminar);

            // Agregar el contenedor al principal
            const contenedor = document.getElementById('ubicaciones-container');
            contenedor.appendChild(nuevoContenedor);
        }

        function eliminarCampoUbicacion(boton) {
            // Eliminar el contenedor del campo correspondiente
            const contenedor = boton.parentElement;
            contenedor.remove();
        }
    </script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>