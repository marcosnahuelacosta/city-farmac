
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('contact-form');

    if (!form) {
        return;
    }

    const message = document.getElementById('contact-message');

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        message.textContent =
            '¡Gracias por contactarte con City Farmac! ' +
            'Este envío es una demostración. ' +
            'Todavía no se transmiten ni guardan los datos.';

        message.hidden = false;

        form.reset();

    });

});
