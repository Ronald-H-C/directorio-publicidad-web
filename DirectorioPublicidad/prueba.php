<?php
include('AgregarServicioLogic.php');
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Servicio</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 20px;
        }

        .form-group img {
            max-width: 100%;
            height: auto;
            margin-top: 10px;
        }

        /* Estilo para la cuadrícula de imágenes */
        .image-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            /* Tres columnas */
            gap: 10px;
        }

        .image-item {
            position: relative;
            width: 100%;
            padding-top: 40%;
            /* Cambiar de 100% a 70% para reducir altura */
            border: 2px dashed #ccc;
            border-radius: 8px;
            overflow: hidden;
            background-color: #222;
        }

        .image-item img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .add-image {
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }

        .add-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
        }

        .remove-button {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: rgba(0, 0, 0, 0.5);
            border: none;
            color: #fff;
            border-radius: 50%;
            cursor: pointer;
            font-size: 14px;
            width: 24px;
            height: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="text-center">Agregar Servicio</h1>

        <!-- Mostrar mensajes de éxito o error -->
        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
        <?php elseif (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Formulario para agregar servicio -->
        <form action="AgregarServicio.php" method="POST" enctype="multipart/form-data">
            <!-- Título -->
            <div class="mb-3">
                <label for="titulo" class="form-label">Título del servicio</label>
                <input type="text" id="titulo" name="titulo" class="form-control" required placeholder="Ingresa el título principal">
            </div>

            <!-- Imagen de logotipo -->
            <div class="mb-3">
                <label for="imagen_logotipo" class="form-label">Logotipo</label>
                <input type="file" id="imagen_logotipo" name="imagen_logotipo" class="form-control" accept="image/*">
            </div>

            <!-- Imagen de portada -->
            <div class="mb-3">
                <label for="imagen_portada" class="form-label">Imagen de portada</label>
                <input type="file" id="imagen_portada" name="imagen_portada" class="form-control" accept="image/*">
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
                <label for="whatsapp" class="form-label">Número de WhatsApp</label>
                <input type="text" id="whatsapp" name="whatsapp" class="form-control" placeholder="Ingresa tu número de WhatsApp">
            </div>

            <!-- Correo electrónico -->
            <div class="mb-3">
                <label for="email_contacto" class="form-label">Correo electrónico</label>
                <input type="email" id="email_contacto" name="email_contacto" class="form-control" required placeholder="Ingresa tu correo electrónico">
            </div>

            <!-- Redes sociales -->
            <div class="mb-3">
                <label for="link_whatsapp" class="form-label">Enlace directo a WhatsApp</label>
                <input type="url" id="link_whatsapp" name="link_whatsapp" class="form-control" placeholder="Ejemplo: https://wa.me/123456789">
            </div>
            <div class="mb-3">
                <label for="link_facebook" class="form-label">Enlace de Facebook</label>
                <input type="url" id="link_facebook" name="link_facebook" class="form-control" placeholder="Ingresa el enlace a tu perfil o página de Facebook">
            </div>
            <div class="mb-3">
                <label for="link_instagram" class="form-label">Enlace de Instagram</label>
                <input type="url" id="link_instagram" name="link_instagram" class="form-control" placeholder="Ingresa el enlace a tu perfil de Instagram">
            </div>

            <!-- Sitio web -->
            <div class="mb-3">
                <label for="sitio_web" class="form-label">Sitio web</label>
                <input type="url" id="sitio_web" name="sitio_web" class="form-control" placeholder="Ingresa el enlace a tu sitio web">
            </div>

            <!-- Categoría -->
            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select id="categoria_id" name="categoria_id" class="form-select" required>
                    <option value="" disabled selected>Selecciona una categoría</option>
                    <?php
                    $categorias = $pdo->query("SELECT id, nombre FROM categorias")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($categorias as $categoria) {
                        echo "<option value='{$categoria['id']}'>" . htmlspecialchars($categoria['nombre']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Descripción -->
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción del servicio</label>
                <textarea id="descripcion" name="descripcion" class="form-control" rows="5" placeholder="Describe tus servicios con detalle"></textarea>
            </div>

            <!-- Imágenes adicionales (carrusel) -->
            <div class="mb-3">
                <label for="imagenes" class="form-label">Imágenes adicionales (para carrusel)</label>
                <div id="imageGrid" class="image-grid">
                    <!-- Plantilla inicial con seis recuadros -->
                    <div class="image-item add-image">
                        <input type="file" id="fileInput1" accept="image/*" onchange="handleFileSelect(event, 1)">
                        <label for="fileInput1" class="add-button">
                            <span>+</span>
                        </label>
                    </div>
                    <div class="image-item add-image">
                        <input type="file" id="fileInput2" accept="image/*" onchange="handleFileSelect(event, 2)">
                        <label for="fileInput2" class="add-button">
                            <span>+</span>
                        </label>
                    </div>
                    <div class="image-item add-image">
                        <input type="file" id="fileInput3" accept="image/*" onchange="handleFileSelect(event, 3)">
                        <label for="fileInput3" class="add-button">
                            <span>+</span>
                        </label>
                    </div>
                    <div class="image-item add-image">
                        <input type="file" id="fileInput4" accept="image/*" onchange="handleFileSelect(event, 4)">
                        <label for="fileInput4" class="add-button">
                            <span>+</span>
                        </label>
                    </div>
                    <div class="image-item add-image">
                        <input type="file" id="fileInput5" accept="image/*" onchange="handleFileSelect(event, 5)">
                        <label for="fileInput5" class="add-button">
                            <span>+</span>
                        </label>
                    </div>
                    <div class="image-item add-image">
                        <input type="file" id="fileInput6" accept="image/*" onchange="handleFileSelect(event, 6)">
                        <label for="fileInput6" class="add-button">
                            <span>+</span>
                        </label>
                    </div>
                </div>
            </div>



            <!-- Botón de enviar -->
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Agregar Servicio</button>
            </div>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>

    <script src="js/bootstrap.min.js"></script>
</body>

</html>