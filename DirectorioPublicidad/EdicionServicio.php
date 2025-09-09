<?php
session_start();
include('Conexion.php');

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    header("Location: IniciarSesion.php");
    exit();
}

// Obtener el servicio a editar
if (!isset($_GET['id'])) {
    die("ID de servicio no especificado.");
}

$servicio_id = intval($_GET['id']);
$usuario_id = $_SESSION['user_id'];

$query = "SELECT * FROM publicidades WHERE id = :id AND usuario_id = :usuario_id";
$stmt = $pdo->prepare($query);
$stmt->execute([':id' => $servicio_id, ':usuario_id' => $usuario_id]);
$servicio = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$servicio) {
    die("Servicio no encontrado o no tienes permisos para editarlo.");
}
// Obtener las imágenes adicionales del carrusel
$query_imagenes = "SELECT * FROM imagenes_carrusel WHERE publicidad_id = :publicidad_id ORDER BY orden ASC";
$stmt_imagenes = $pdo->prepare($query_imagenes);
$stmt_imagenes->execute([':publicidad_id' => $servicio_id]);
$imagenes_carrusel = $stmt_imagenes->fetchAll(PDO::FETCH_ASSOC);


// Obtener categorías para el select
$query_categorias = "SELECT * FROM categorias";
$stmt_categorias = $pdo->query($query_categorias);
$categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

// Consultar las ubicaciones relacionadas con el servicio
$query = "SELECT * FROM ubicaciones WHERE publicidad_id = :publicidad_id";
$stmt = $pdo->prepare($query);
$stmt->execute([':publicidad_id' => $servicio_id]);
$ubicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Servicio</title>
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



        .form-container {
            background: rgba(255, 10, 10, 0.7);
            color: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2), 0 4px 30px rgba(255, 255, 255, 0.3);
        }

        .form-container h1 {
            text-align: center;
        }

        .form-actions {
            text-align: center;
        }

        img {
            max-width: 100px;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container-sm mt-5 mb-5">
        <div class="form-container">
            <h1>Editar Servicio</h1>
            <a href="MisServicios.php" class="btn btn-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Volver Atrás
            </a>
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
                <?php elseif (!empty($_SESSION['mensaje'])): ?>
                    <div class="alert alert-success text-center">
                        <?php echo htmlspecialchars($_SESSION['mensaje']); ?>
                        <?php unset($_SESSION['mensaje']); ?>
                    </div>
                <?php endif; ?>
            </div>

            <form action="EdicionServicioLogic.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="servicio_id" value="<?php echo $servicio['id']; ?>">

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título:</label>
                    <input type="text" id="titulo" name="titulo" class="form-control" value="<?php echo htmlspecialchars($servicio['titulo']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required><?php echo htmlspecialchars($servicio['descripcion']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría:</label>
                    <select id="categoria_id" name="categoria_id" class="form-select" required>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo $categoria['id']; ?>" <?php echo $categoria['id'] == $servicio['categoria_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categoria['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" value="<?php echo htmlspecialchars($servicio['direccion']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="telefono_1" class="form-label">Teléfono 1:</label>
                    <input type="text" id="telefono_1" name="telefono_1" class="form-control" value="<?php echo htmlspecialchars($servicio['telefono_1']); ?>">
                </div>

                <div class="mb-3">
                    <label for="telefono_2" class="form-label">Teléfono 2:</label>
                    <input type="text" id="telefono_2" name="telefono_2" class="form-control" value="<?php echo htmlspecialchars($servicio['telefono_2']); ?>">
                </div>

                <!-- WhatsApp -->
                <div class="mb-3">
                    <label for="whatsapp-container" class="form-label">Números de WhatsApp</label>
                    <div id="whatsapp-container">
                        <?php
                        $whatsapp_list = json_decode($servicio['whatsapp'], true) ?: [];
                        foreach ($whatsapp_list as $numero) {
                            echo '
            <div class="input-group mb-2">
                <input type="text" name="whatsapp[]" class="form-control" value="' . htmlspecialchars($numero) . '">
                <button type="button" class="btn btn-danger" onclick="eliminarCampoWhatsApp(this)">Eliminar</button>
            </div>';
                        }
                        ?>
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="agregarCampoWhatsApp()">Agregar otro número</button>
                </div>

                <div class="mb-3">
                    <label for="email_contacto" class="form-label">Email de contacto:</label>
                    <input type="email" id="email_contacto" name="email_contacto" class="form-control" value="<?php echo htmlspecialchars($servicio['email_contacto']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="sitio_web" class="form-label">Sitio web:</label>
                    <input type="text" id="sitio_web" name="sitio_web" class="form-control" value="<?php echo htmlspecialchars($servicio['sitio_web']); ?>">
                </div>

                <div class="mb-3">
                    <label for="link_whatsapp" class="form-label">Link de WhatsApp:</label>
                    <input type="url" id="link_whatsapp" name="link_whatsapp" class="form-control" value="<?php echo htmlspecialchars($servicio['link_whatsapp']); ?>">
                </div>

                <div class="mb-3">
                    <label for="link_facebook" class="form-label">Link de Facebook:</label>
                    <input type="url" id="link_facebook" name="link_facebook" class="form-control" value="<?php echo htmlspecialchars($servicio['link_facebook']); ?>">
                </div>

                <div class="mb-3">
                    <label for="link_instagram" class="form-label">Link de Instagram:</label>
                    <input type="url" id="link_instagram" name="link_instagram" class="form-control" value="<?php echo htmlspecialchars($servicio['link_instagram']); ?>">
                </div>
                <div class="mb-3">
                    <label for="link_tiktok" class="form-label">Enlace de Tiktok</label>
                    <input type="url" id="link_tiktok" name="link_tiktok" class="form-control" value="<?php echo htmlspecialchars($servicio['link_tiktok']); ?>">
                </div>
                <div class="mb-3">
                    <label for="link_youtube" class="form-label">Enlace de Youtube</label>
                    <input type="url" id="link_youtube" name="link_youtube" class="form-control" value="<?php echo htmlspecialchars($servicio['link_youtube']); ?>">
                </div>
                <div class="mb-3">
                    <label for="link_video" class="form-label">Enlace de video destacado de Youtube</label>
                    <input type="url" id="link_video" name="link_video" class="form-control" value="<?php echo htmlspecialchars($servicio['link_video']); ?>">
                </div>
                <!-- Ubicaciones -->
                <label for="link_video" class="form-label">Enlace de Ubicaciones</label>
                <input type="hidden" id="ubicaciones_eliminadas" name="ubicaciones_eliminadas" value="">

                <div id="ubicaciones-container">
                    <?php foreach ($ubicaciones as $ubicacion): ?>
                        <div class="ubicacion-item mb-2 d-flex align-items-center" data-id="<?= htmlspecialchars($ubicacion['id']) ?>">
                            <input type="hidden" name="ubicacion_ids[]" value="<?= htmlspecialchars($ubicacion['id']) ?>">
                            <input type="url" name="google_maps[]" class="form-control me-2"
                                value="<?= htmlspecialchars($ubicacion['enlace_google_maps']) ?>"
                                placeholder="Ingresa el enlace de Google Maps">
                            <button type="button" class="btn btn-danger btn-sm" onclick="marcarComoEliminado(this)">Eliminar</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-secondary" onclick="agregarCampoUbicacion()">Agregar otro enlace</button>

                <!-- Horarios que hay en la base de datos a midificar-->
                <!-- Horarios de atención -->
                <div class="mb-3">
                    <label for="horarios_atencion" class="form-label">Horarios de atención</label>
                    <ul class="list-group" id="horarios-container">
                        <?php
                        // Recuperar los datos de la base de datos, asumiendo que ya has obtenido la variable $servicio
                        $horarios_atencion = htmlspecialchars(trim($servicio['horarios_atencion'])); // Recupera el string de horarios

                        // Separar el string usando el delimitador "|"
                        $horarios_array = explode('|', $horarios_atencion);

                        // Ahora puedes asignar cada horario a su respectiva variable
                        $horario_lunes = isset($horarios_array[0]) ? $horarios_array[0] : '';
                        $horario_martes = isset($horarios_array[1]) ? $horarios_array[1] : '';
                        $horario_miercoles = isset($horarios_array[2]) ? $horarios_array[2] : '';
                        $horario_jueves = isset($horarios_array[3]) ? $horarios_array[3] : '';
                        $horario_viernes = isset($horarios_array[4]) ? $horarios_array[4] : '';
                        $horario_sabado = isset($horarios_array[5]) ? $horarios_array[5] : '';
                        $horario_domingo = isset($horarios_array[6]) ? $horarios_array[6] : '';
                        ?>

                        <li class="list-group-item">
                            <input type="text" name="horario_lunes" class="form-control" placeholder="Lunes: Horarios" value="<?php echo htmlspecialchars($horario_lunes); ?>">
                            <input type="text" name="horario_martes" class="form-control" placeholder="Martes: Horarios" value="<?php echo htmlspecialchars($horario_martes); ?>">
                            <input type="text" name="horario_miercoles" class="form-control" placeholder="Miércoles: Horarios" value="<?php echo htmlspecialchars($horario_miercoles); ?>">
                            <input type="text" name="horario_jueves" class="form-control" placeholder="Jueves: Horarios" value="<?php echo htmlspecialchars($horario_jueves); ?>">
                            <input type="text" name="horario_viernes" class="form-control" placeholder="Viernes: Horarios" value="<?php echo htmlspecialchars($horario_viernes); ?>">
                            <input type="text" name="horario_sabado" class="form-control" placeholder="Sábado: Horarios" value="<?php echo htmlspecialchars($horario_sabado); ?>">
                            <input type="text" name="horario_domingo" class="form-control" placeholder="Domingo: Horarios" value="<?php echo htmlspecialchars($horario_domingo); ?>">
                        </li>
                    </ul>
                    <input type="hidden" id="horarios_atencion" name="horarios_atencion" value="<?php echo htmlspecialchars($horarios_atencion); ?>">
                </div>


                <!--  -->
                <div class="mb-3">
                    <label for="imagen_logotipo" class="form-label">Imagen Logotipo (opcional):</label>
                    <input type="file" id="imagen_logotipo" name="imagen_logotipo" class="form-control">
                    <img src="<?php echo $servicio['imagen_logotipo']; ?>" alt="Logotipo">
                </div>

                <div class="mb-3">
                    <label for="imagen_portada" class="form-label">Imagen Portada (opcional):</label>
                    <input type="file" id="imagen_portada" name="imagen_portada" class="form-control">
                    <img src="<?php echo $servicio['imagen_portada']; ?>" alt="Portada">
                </div>
                <div class="mb-3">
                    <label for="imagen_destacada" class="form-label">Imagen destacada (opcional):</label>
                    <input type="file" id="imagen_destacada" name="imagen_destacada" class="form-control">
                    <img src="<?php echo $servicio['imagen_destacada']; ?>" alt="Destacada">
                </div>

                <div class="mb-3">
                    <label for="imagenes" class="form-label">Imágenes Adicionales (máximo 5):</label>
                    <input type="file" id="imagenes" name="imagenes[]" class="form-control" multiple onchange="validarArchivos()">

                    <div class="mt-3">
                        <p id="error-msg" style="color: red; display: none;">Solo puedes seleccionar un máximo de 5 imágenes.</p>

                        <div class="mt-3">
                            <?php foreach ($imagenes_carrusel as $imagen): ?>
                                <?php if (!empty($imagen['imagen_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($imagen['imagen_url']); ?>" alt="Imagen adicional" style="max-width: 100px; margin-right: 10px;">
                                <?php else: ?>
                                    <p>Imagen no disponible</p>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para validar la cantidad de archivos seleccionados
        function validarArchivos() {
            var archivos = document.getElementById('imagenes').files;
            var errorMsg = document.getElementById('error-msg');

            // Verifica si el número de archivos seleccionados excede el máximo permitido
            if (archivos.length > 5) {
                errorMsg.style.display = 'block'; // Muestra el mensaje de error
                errorMsg.style.color = 'white';
                document.getElementById('imagenes').setCustomValidity("Solo puedes seleccionar un máximo de 5 imágenes.");
            } else {
                errorMsg.style.display = 'none'; // Oculta el mensaje de error
                document.getElementById('imagenes').setCustomValidity(""); // Resetea el mensaje de error
            }
        }
    </script>
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            // Concatenar los horarios de los días de la semana
            const horarios = Array.from(document.querySelectorAll('#horarios-container input'))
                .map(input => input.value.trim()) // Obtener los valores de los inputs
                .join('|'); // Concatenar con "|" como delimitador

            // Asignar el valor concatenado al campo oculto
            document.getElementById('horarios_atencion').value = horarios;
        });
    </script>
    <script>
        function agregarCampoUbicacion() {
            const container = document.getElementById('ubicaciones-container');
            const div = document.createElement('div');
            div.classList.add('ubicacion-item', 'mb-2', 'd-flex', 'align-items-center');
            div.innerHTML = `
                <input type="url" name="google_maps[]" class="form-control me-2" placeholder="Ingresa el enlace de Google Maps">
                <button type="button" class="btn btn-danger btn-sm" onclick="marcarComoEliminado(this)">Eliminar</button>
            `;
            container.appendChild(div);
        }

        function marcarComoEliminado(button) {
            const parentDiv = button.closest('.ubicacion-item');
            const id = parentDiv.dataset.id;
            if (id) {
                const eliminadosField = document.getElementById('ubicaciones_eliminadas');
                eliminadosField.value += (eliminadosField.value ? ',' : '') + id;
            }
            parentDiv.remove();
        }
    </script>

    <script>
        function agregarCampoWhatsApp() {
            const container = document.getElementById('whatsapp-container');
            const group = document.createElement('div');
            group.classList.add('input-group', 'mb-2');

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'whatsapp[]';
            input.classList.add('form-control');

            const button = document.createElement('button');
            button.type = 'button';
            button.classList.add('btn', 'btn-danger');
            button.textContent = 'Eliminar';
            button.onclick = function() {
                eliminarCampoWhatsApp(button);
            };

            group.appendChild(input);
            group.appendChild(button);
            container.appendChild(group);
        }

        function eliminarCampoWhatsApp(button) {
            const group = button.parentElement;
            group.remove();
        }
    </script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>