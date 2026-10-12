
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('review-form');

    if (!form) {
        return;
    }

    const message = document.getElementById('review-message');

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        message.textContent =
            '¡Gracias por tu opinión! ' +
            'El envío es una demostración: todavía no se guardan comentarios.';

        message.hidden = false;

        form.reset();

    });

});
