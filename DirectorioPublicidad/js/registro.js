// Este código mueve el foco al primer mensaje de éxito o error cuando la página se carga
window.onload = function () {
    // Verifica si existe un mensaje de éxito o error
    var successMessage = document.querySelector('.alert-success');
    var errorMessage = document.querySelector('.alert-danger');

    // Si hay un mensaje de éxito, mueve el foco a él
    if (successMessage) {
        successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    // Si no hay mensaje de éxito, pero hay un mensaje de error, mueve el foco a él
    else if (errorMessage) {
        errorMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
};
