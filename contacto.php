
<?php

$pageTitle = 'Contáctenos';

require_once __DIR__ . '/includes/public/header.php';

?>

<section class="contact-header">
    <p class="eyebrow">Estamos para ayudarte</p>
    <h1>Contáctenos</h1>
    <p>
        Completá el formulario y nuestro equipo podrá orientarte
        sobre tu consulta.
    </p>
</section>

<div class="contact-layout">

    <section class="contact-information">
        <h2>Hablemos</h2>

        <p>
            En City Farmac queremos brindarte una buena experiencia.
            Dejanos tu consulta y contanos cómo podemos ayudarte.
        </p>

        <div class="contact-benefit">
            <span aria-hidden="true">💊</span>
            <div>
                <h3>Productos</h3>
                <p>Consultas sobre nuestro catálogo.</p>
            </div>
        </div>

        <div class="contact-benefit">
            <span aria-hidden="true">🧴</span>
            <div>
                <h3>Cuidado personal</h3>
                <p>Información sobre nuestras categorías.</p>
            </div>
        </div>

        <div class="contact-benefit">
            <span aria-hidden="true">💬</span>
            <div>
                <h3>Atención al cliente</h3>
                <p>Estamos para escuchar tus consultas.</p>
            </div>
        </div>
    </section>

    <section class="contact-form-container">

        <h2>Envianos tu consulta</h2>

        <form id="contact-form" class="site-form">

            <div class="form-field">
                <label for="nombre">Nombre y apellido</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    autocomplete="name"
                    minlength="3"
                    maxlength="100"
                    placeholder="Ej.: Juan Pérez"
                    required>
            </div>

            <div class="form-field">
                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    maxlength="150"
                    placeholder="nombre@ejemplo.com"
                    required>
            </div>

            <div class="form-field">
                <label for="telefono">Teléfono</label>
                <input
                    type="tel"
                    id="telefono"
                    name="telefono"
                    autocomplete="tel"
                    maxlength="30"
                    placeholder="Ej.: 11 1234-5678"
                    required>
            </div>

            <div class="form-field">
                <label for="area">Área de la empresa</label>
                <select id="area" name="area" required>
                    <option value="">Seleccioná un área</option>
                    <option value="ventas">Ventas y productos</option>
                    <option value="atencion">Atención al cliente</option>
                    <option value="marketing">Marketing y promociones</option>
                    <option value="recursos-humanos">Recursos humanos</option>
                    <option value="proveedores">Proveedores</option>
                    <option value="otra">Otra consulta</option>
                </select>
            </div>

            <div class="form-field">
                <label for="comentario">Tu consulta</label>
                <textarea
                    id="comentario"
                    name="comentario"
                    rows="5"
                    minlength="10"
                    maxlength="1500"
                    placeholder="Escribí tu consulta..."
                    required></textarea>
            </div>

            <button type="submit" class="button button-primary">
                Enviar consulta
            </button>

            <p id="contact-message"
               class="form-message"
               role="status"
               hidden></p>

        </form>

    </section>

</div>

<script src="<?= BASE_URL ?>/assets/js/contacto.js" defer></script>

<?php require_once __DIR__ . '/includes/public/footer.php'; ?>
