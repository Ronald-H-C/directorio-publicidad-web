<?php

include('AgregarServicioAdministradorLogic.php');
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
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
        <h1 class="text-center text-white">Agregar Servicio</h1>
        <a href="GestionarPublicidades.php" class="btn btn-primary mb-3">
            <i class="bi bi-house"></i> Volver al Panel de Administración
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
            <!-- Formulario de registro -->
            <form action="AgregarServicioAdministradorLogic.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                Registro de Datos del Servicio
                            </div>
                            <div class="card-body">



                                <!-- Título -->
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Nombre de la empresa</label>
                                    <input type="text" id="titulo" name="titulo" class="form-control" required placeholder="Ingresa el título principal">
                                </div>
                                <!-- Descripción -->
                                <div class="mb-3">
                                    <label for="descripcion" class="form-label">Descripción del servicio</label>
                                    <textarea id="descripcion" name="descripcion" class="form-control" rows="5" placeholder="Describe tus servicios con detalle"></textarea>
                                </div>
                                <!-- Dirección -->
                                <div class="mb-3">
                                    <label for="direccion" class="form-label">Dirección</label>
                                    <input type="text" id="direccion" name="direccion" class="form-control" required placeholder="Ingresa la dirección">
                                </div>

                                <!-- Teléfonos -->
                                <div class="mb-3">
                                    <label for="telefono_1" class="form-label">Teléfono principal</label>
                                    <input type="text" id="telefono_1" name="telefono_1" class="form-control" required placeholder="Ingresa el teléfono principal">
                                </div>
                                <div class="mb-3">
                                    <label for="telefono_2" class="form-label">Teléfono secundario (opcional)</label>
                                    <input type="text" id="telefono_2" name="telefono_2" class="form-control" placeholder="Ingresa un teléfono adicional">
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

                                <!-- Correo electrónico -->
                                <div class="mb-3">
                                    <label for="email_contacto" class="form-label">Correo electrónico</label>
                                    <input type="email" id="email_contacto" name="email_contacto" class="form-control" required placeholder="Ingresa tu correo electrónico">
                                </div>

                                <!-- Categoría -->
                                <div class="mb-3">
                                    <label for="categoria_id" class="form-label">Categoría</label>
                                    <select id="categoria_id" name="categoria_id" class="form-select" required>
                                        <option value="" disabled selected>Selecciona una categoría</option>
                                        <?php
                                        $categorias = $pdo->query("SELECT id, nombre FROM categorias")->fetchAll(PDO::FETCH_ASSOC);
                                        if (!empty($categorias)) {
                                            foreach ($categorias as $categoria) {
                                                echo "<option value='{$categoria['id']}'>" . htmlspecialchars($categoria['nombre']) . "</option>";
                                            }
                                        } else {
                                            echo "<option value='' disabled>No hay categorías disponibles</option>";
                                        }
                                        ?>
                                    </select>
                                </div>


                                <!-- Horarios de atención -->
                                <div class="mb-3">
                                    <label for="horarios_atencion" class="form-label">Horarios de atención</label>
                                    <ul class="list-group" id="horarios-container">
                                        <li class="list-group-item">
                                            <input type="text" name="horario_lunes" class="form-control" placeholder="Lunes: Horarios" value="Lunes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM">
                                            <input type="text" name="horario_martes" class="form-control" placeholder="Martes: Horarios" value="Martes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM">
                                            <input type="text" name="horario_miercoles" class="form-control" placeholder="Miércoles: Horarios" value="Miércoles: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM">
                                            <input type="text" name="horario_jueves" class="form-control" placeholder="Jueves: Horarios" value="Jueves: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM">
                                            <input type="text" name="horario_viernes" class="form-control" placeholder="Viernes: Horarios" value="Viernes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM">
                                            <input type="text" name="horario_sabado" class="form-control" placeholder="Sábado: Horarios" value="Sábado: 8:30 AM a 12:30 PM">
                                            <input type="text" name="horario_domingo" class="form-control" placeholder="Domingo: Horarios" value="Domingo: Cerrado">
                                        </li>
                                    </ul>
                                    <input type="hidden" id="horarios_atencion" name="horarios_atencion">
                                </div>
                                <p class="text-white">Edita los horarios según tu preferencia y necesidades.</p>


                            </div>
                        </div>
                    </div>

                    <!-- Cambiar Contraseña -->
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
                                <div class="mb-3">
                                    <label for="link_tiktok" class="form-label">Enlace directo a Tiktok (opcional)</label>
                                    <input type="url" id="link_tiktok" name="link_tiktok" class="form-control" placeholder="Ejemplo: https://www.tiktok.com/@ahorahistoriadebolivia">
                                </div>
                                <div class="mb-3">
                                    <label for="link_youtube" class="form-label">Enlace directo a Youtube (opcional)</label>
                                    <input type="url" id="link_youtube" name="link_youtube" class="form-control" placeholder="Ejemplo: https://www.youtube.com/channel/UCCqNxGn0qrvXjWBOWqiHmjw">
                                </div>
                                <div class="mb-3">
                                    <label for="link_video" class="form-label">Enlace URL de tu video destacado en Youtube (opcional)</label>
                                    <input type="url" id="link_video" name="link_video" class="form-control" placeholder="Ejemplo: https://youtu.be/EgAdLvr5qJw">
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

                                <!-- Imagen de portada -->
                                <div class="mb-3">
                                    <label for="imagen_portada" class="form-label">Imagen de portada</label>
                                    <input type="file" id="imagen_portada" name="imagen_portada" class="form-control" accept="image/*" onchange="validarProporcion(event, 'portada', false)">
                                    <small class="text-white" id="portada-error"></small>
                                </div>

                                <!-- Imagen destacada -->
                                <div class="mb-3">
                                    <label for="imagen_destacada" class="form-label">Imagen destacada</label>
                                    <input type="file" id="imagen_destacada" name="imagen_destacada" class="form-control" accept="image/*" onchange="validarProporcion(event, 'destacada', true)">
                                    <small class="text-white" id="destacada-error"></small>
                                </div>
                                <!-- Imágenes adicionales para el carrusel -->
                                <div class="mb-3">
                                    <label for="imagenes_adicionales" class="form-label">Imágenes adicionales</label>
                                    <input type="file" id="imagenes_adicionales" name="imagenes_adicionales[]" class="form-control" accept="image/*" multiple onchange="previsualizarImagenes('imagenes_adicionales', 'imagenes_preview')">
                                    <small class="form-text text-muted">
                                        <p class="text-white">
                                            Puedes subir varias imágenes (hasta 5) para mostrar más detalles de tu servicio.
                                        </p>
                                    </small>
                                </div>

                                <!-- Contenedor para la previsualización de imágenes -->
                                <div id="imagenes_preview" class="d-flex flex-wrap"></div>



                            </div>
                        </div>
                    </div>
                    <div class="form-actions text-center">
                        <button type="submit" name="agregar_servicio" class="btn btn-primary btn-lg ">Agregar Servicio</button>
                    </div>
                </div>
            </form>
            <!-- fin formulario -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
        function previsualizarImagenes(inputId, previewContainerId) {
            const input = document.getElementById(inputId);
            const previewContainer = document.getElementById(previewContainerId);

            // Limpiar contenedor de previsualización
            previewContainer.innerHTML = "";

            // Verificar si el número de imágenes seleccionadas es mayor a 5
            if (input.files.length > 5) {
                alert("Solo puedes cargar hasta 5 imágenes."); // Mostrar alerta si hay más de 5 imágenes
                input.value = ""; // Limpiar el input para evitar cargar más de 5
                return; // Detener la función para no procesar más imágenes
            }

            // Para cada archivo, mostrar la imagen
            Array.from(input.files).forEach((file) => {
                if (file.type.startsWith("image/")) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imgContainer = document.createElement("div");
                        imgContainer.className = "position-relative me-2 mb-2";
                        imgContainer.style.width = "150px";
                        imgContainer.style.height = "150px";
                        imgContainer.style.overflow = "hidden";
                        imgContainer.style.backgroundColor = "white"; // Fondo blanco
                        imgContainer.style.borderRadius = "12px"; // Bordes redondeados
                        imgContainer.style.boxShadow = "0 4px 8px rgba(0, 0, 0, 0.1)"; // Sombra sutil

                        const img = document.createElement("img");
                        img.src = e.target.result;
                        img.alt = "Vista previa";
                        img.className = "img-fluid";
                        img.style.objectFit = "contain";
                        img.style.width = "100%";
                        img.style.height = "100%";

                        // Crear el botón de eliminar
                        const deleteBtn = document.createElement("button");
                        deleteBtn.textContent = "X";
                        deleteBtn.className = "btn btn-danger position-absolute top-0 end-0 p-1";
                        deleteBtn.style.fontSize = "14px";
                        deleteBtn.style.borderRadius = "50%";
                        deleteBtn.style.backgroundColor = "rgba(255, 0, 0, 0.7)";
                        deleteBtn.style.color = "white";
                        deleteBtn.onclick = function() {
                            imgContainer.remove();
                        };

                        imgContainer.appendChild(img);
                        imgContainer.appendChild(deleteBtn);
                        previewContainer.appendChild(imgContainer);
                    };
                    reader.readAsDataURL(file);
                }
            });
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
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            // Concatenar horarios
            const horarios = Array.from(document.querySelectorAll('#horarios-container input'))
                .map(input => input.value.trim())
                .join('|'); // Usar "|" como separador
            document.getElementById('horarios_atencion').value = horarios;
        });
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
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>