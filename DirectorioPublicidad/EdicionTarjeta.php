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

$tarjeta_id = intval($_GET['id']);
$usuario_id = $_SESSION['user_id'];

$query = "SELECT * FROM tarjetas_digitales WHERE id = :id AND usuario_id = :usuario_id";
$stmt = $pdo->prepare($query);
$stmt->execute([':id' => $tarjeta_id, ':usuario_id' => $usuario_id]);
$tarjeta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarjeta) {
    die("Servicio no encontrado o no tienes permisos para editarlo.");
}
// Consultar las ubicaciones relacionadas con la tarjeta
$query = "SELECT id, tarjeta_id, enlace_google_maps, latitud, longitud FROM tarjeta_ubicaciones WHERE tarjeta_id = :tarjeta_id";
$stmt = $pdo->prepare($query);

// Asegúrate de que `$servicio_id` esté definido y seguro
$stmt->execute([':tarjeta_id' => $tarjeta_id]);

// Obtener todas las ubicaciones como un arreglo asociativo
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
            <a href="MisTarjetas.php" class="btn btn-secondary mb-3">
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

            <form action="EdicionTarjetaLogic.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="tarjeta_id" value="<?php echo $tarjeta['id']; ?>">

                <div class="mb-3">
                    <label for="nombre_completo" class="form-label">Nombre Completo:</label>
                    <input type="text" id="nombre_completo" name="nombre_completo" class="form-control" value="<?php echo htmlspecialchars($tarjeta['nombre_completo']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="cargo" class="form-label">Cargo:</label>
                    <input type="text" id="cargo" name="cargo" class="form-control" rows="4" value="<?php echo htmlspecialchars($tarjeta['cargo']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required><?php echo htmlspecialchars($tarjeta['descripcion']); ?></textarea>
                </div>
                <!-- WhatsApp -->
                <div class="mb-3">
                    <label for="whatsapp-container" class="form-label">Números de WhatsApp</label>
                    <div id="whatsapp-container">
                        <?php
                        $whatsapp_list = json_decode($tarjeta['whatsapp'], true) ?: [];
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
                    <label for="telefono_1" class="form-label">Teléfono 1:</label>
                    <input type="text" id="telefono_1" name="telefono_1" class="form-control" value="<?php echo htmlspecialchars($tarjeta['telefono_1']); ?>">
                </div>

                <div class="mb-3">
                    <label for="telefono_2" class="form-label">Teléfono 2:</label>
                    <input type="text" id="telefono_2" name="telefono_2" class="form-control" value="<?php echo htmlspecialchars($tarjeta['telefono_2']); ?>">
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" value="<?php echo htmlspecialchars($tarjeta['direccion']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email_contacto" class="form-label">Email de contacto:</label>
                    <input type="email" id="email_contacto" name="email_contacto" class="form-control" value="<?php echo htmlspecialchars($tarjeta['email_contacto']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="link_whatsapp" class="form-label">Link de WhatsApp:</label>
                    <input type="url" id="link_whatsapp" name="link_whatsapp" class="form-control" value="<?php echo htmlspecialchars($tarjeta['link_whatsapp']); ?>">
                </div>
                <div class="mb-3">
                    <label for="link_facebook" class="form-label">Link de Facebook:</label>
                    <input type="url" id="link_facebook" name="link_facebook" class="form-control" value="<?php echo htmlspecialchars($tarjeta['link_facebook']); ?>">
                </div>
                <div class="mb-3">
                    <label for="link_instagram" class="form-label">Link de Instagram:</label>
                    <input type="url" id="link_instagram" name="link_instagram" class="form-control" value="<?php echo htmlspecialchars($tarjeta['link_instagram']); ?>">
                </div>
                <div class="mb-3">
                    <label for="sitio_web" class="form-label">Sitio web:</label>
                    <input type="text" id="sitio_web" name="sitio_web" class="form-control" value="<?php echo htmlspecialchars($tarjeta['sitio_web']); ?>">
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
                <!--  -->
                <div class="mb-3">
                    <label for="imagen_logotipo" class="form-label">Imagen Logotipo (opcional):</label>
                    <input type="file" id="imagen_logotipo" name="imagen_logotipo" class="form-control">
                    <img src="<?php echo $tarjeta['imagen_logotipo']; ?>" alt="Logotipo">
                </div>
                <div class="mb-3">
                    <label for="imagen_perfil" class="form-label">Imagen de perfil</label>
                    <input type="file" id="imagen_perfil" name="imagen_perfil" class="form-control">
                    <img src="<?php echo $tarjeta['imagen_perfil']; ?>" alt="Portada">
                </div>
                <div class="mb-3">
                    <label for="imagen_qr" class="form-label">Imagen QR</label>
                    <input type="file" id="imagen_qr" name="imagen_qr" class="form-control">
                    <img src="<?php echo $tarjeta['imagen_qr']; ?>" alt="Destacada">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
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