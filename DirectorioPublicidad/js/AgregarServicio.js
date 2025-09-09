// Referencia al contenedor de las imágenes
const imageGrid = document.getElementById('imageGrid');

// Función para manejar la selección de archivos
function handleFileSelect(event) {
    const files = event.target.files;

    for (const file of files) {
        const reader = new FileReader();

        reader.onload = function (e) {
            // Crear el contenedor de la imagen
            const imageItem = document.createElement('div');
            imageItem.classList.add('image-item');

            // Contenido del contenedor (imagen y botón de eliminar)
            imageItem.innerHTML = `
                <img src="${e.target.result}" alt="Imagen adicional">
                <button class="remove-button" type="button">×</button>
            `;

            // Agregar el evento al botón de eliminar
            const removeButton = imageItem.querySelector('.remove-button');
            removeButton.addEventListener('click', () => {
                imageGrid.removeChild(imageItem); // Eliminar el recuadro de la imagen
            });

            // Insertar la imagen antes del botón "+" para agregar más imágenes
            imageGrid.insertBefore(imageItem, imageGrid.querySelector('.add-image'));
        };

        // Leer la imagen como URL
        reader.readAsDataURL(file);
    }

    // Resetear el input para permitir cargar la misma imagen nuevamente
    event.target.value = '';
}

// Evento para manejar el botón "+" al cargar imágenes
const fileInput = document.getElementById('fileInput');
fileInput.addEventListener('change', handleFileSelect);

