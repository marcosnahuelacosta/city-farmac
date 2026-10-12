<?php

$pageTitle = 'Detalle del producto';

$productos = [
    1 => [
        'nombre' => 'Proteína Whey',
        'marca' => 'ENA',
        'modelo' => 'Whey Protein 1 kg',
        'categoria' => 'Suplementos',
        'precio' => 42500,
        'ranking' => 5,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/243161-1200-auto?v=638211442368130000&width=1200&height=auto&aspect=true',
        'descripcion' => 'Suplemento proteico en polvo para complementar la alimentación y la recuperación muscular.'
    ],
    2 => [
        'nombre' => 'Agua micelar',
        'marca' => 'Garnier',
        'modelo' => 'Agua Micelar 200 ml',
        'categoria' => 'Cuidado personal',
        'precio' => 12800,
        'ranking' => 4,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/287289-1200-auto?v=639038376102700000&width=1200&height=auto&aspect=true',
        'descripcion' => 'Producto de limpieza facial para ayudar a retirar impurezas y restos de maquillaje.'
    ],
    3 => [
        'nombre' => 'Paleta de sombras',
        'marca' => 'Maybelline',
        'modelo' => 'The Nudes',
        'categoria' => 'Maquillaje',
        'precio' => 28900,
        'ranking' => 5,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/183526-1200-auto?v=636861739116300000&width=1200&height=auto&aspect=true',
        'descripcion' => 'Paleta de sombras con tonos combinables para crear distintos estilos de maquillaje.'
    ],
    4 => [
        'nombre' => 'EDP Cher Onyx',
        'marca' => 'Cher',
        'modelo' => 'Fragancia 100 ml',
        'categoria' => 'Fragancias',
        'precio' => 56000,
        'ranking' => 4,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/298755-1200-auto?v=639231721794670000&width=1200&height=auto&aspect=true',
        'descripcion' => 'Fragancia para uso diario, presentada en un frasco de diseño elegante.'
    ],
    5 => [
        'nombre' => 'Crema hidratante',
        'marca' => 'Nivea',
        'modelo' => 'Crema facial',
        'categoria' => 'Cuidado personal',
        'precio' => 15700,
        'ranking' => 4,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/253279-1200-auto?v=638465524078670000&width=1200&height=auto&aspect=true',
        'descripcion' => 'Crema de uso cosmético diseñada para hidratar y suavizar la piel.'
    ],
    6 => [
        'nombre' => 'Protector solar',
        'marca' => 'Nivea',
        'modelo' => 'Protector solar FPS 50',
        'categoria' => 'Cuidado personal',
        'precio' => 22100,
        'ranking' => 5,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/250027-1200-auto?v=638373853079000000&width=1200&height=auto&aspect=true',
        'descripcion' => 'Protector solar para ayudar a proteger la piel frente a la radiación ultravioleta. Seguí las indicaciones del envase.'
    ],
    7 => [
        'nombre' => 'Shampoo nutritivo',
        'marca' => 'Natura',
        'modelo' => 'Shampoo 300 ml',
        'categoria' => 'Cuidado capilar',
        'precio' => 9900,
        'ranking' => 3,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/247190-1200-auto?v=638356782103400000&width=1200&height=auto&aspect=true',
        'descripcion' => 'Shampoo de cuidado capilar para la limpieza habitual del cabello.'
    ],
    8 => [
        'nombre' => 'Apósitos adhesivos',
        'marca' => 'Curitas',
        'modelo' => 'Apósitos adhesivos',
        'categoria' => 'Primeros auxilios',
        'precio' => 3500,
        'ranking' => 4,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/212351-1200-auto?v=637604671408000000&width=1200&height=auto&aspect=true',
        'descripcion' => 'Apósitos adhesivos para cubrir pequeñas heridas superficiales.'
    ]
];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || !isset($productos[$id])) {
    http_response_code(404);
    $pageTitle = 'Producto no encontrado';
}

require_once __DIR__ . '/includes/public/header.php';

?>

<?php if (!$id || !isset($productos[$id])): ?>

    <section class="detail-not-found">
        <span aria-hidden="true">🔎</span>
        <h1>Producto no encontrado</h1>
        <p>El producto que buscás no existe en nuestro catálogo.</p>

        <a class="button button-primary"
           href="<?= BASE_URL ?>/productos.php">
            Volver al catálogo
        </a>
    </section>

<?php else: ?>

    <?php
    $producto = $productos[$id];

    $comentarios = [
        [
            'nombre' => 'María',
            'fecha' => '05/10/2026',
            'ranking' => 5,
            'texto' => 'Muy buen producto. La presentación es excelente.',
            'aprobado' => true
        ],
        [
            'nombre' => 'Lucas',
            'fecha' => '02/10/2026',
            'ranking' => 4,
            'texto' => 'Buena experiencia de compra.',
            'aprobado' => true
        ],
        [
            'nombre' => 'Comentario pendiente',
            'fecha' => '06/10/2026',
            'ranking' => 1,
            'texto' => 'Este comentario todavía no debe mostrarse.',
            'aprobado' => false
        ]
    ];

    $comentariosAprobados = [];

    foreach ($comentarios as $comentario) {
        if ($comentario['aprobado']) {
            $comentariosAprobados[] = $comentario;
        }
    }

    ?>

    <nav class="breadcrumbs" aria-label="Ruta de navegación">
        <a href="<?= BASE_URL ?>/index.php">Inicio</a>
        <span aria-hidden="true">/</span>
        <a href="<?= BASE_URL ?>/productos.php">Productos</a>
        <span aria-hidden="true">/</span>
        <span><?= htmlspecialchars($producto['nombre']) ?></span>
    </nav>

    <section class="product-detail">

        <div class="detail-image">
            <?php if (filter_var($producto['imagen'], FILTER_VALIDATE_URL)): ?>
                <img src="<?= htmlspecialchars($producto['imagen']) ?>" 
                     alt="<?= htmlspecialchars($producto['nombre']) ?>">
            <?php else: ?>
                <span aria-hidden="true"><?= $producto['imagen'] ?></span>
            <?php endif; ?>
        </div>

        <div class="detail-info">

            <p class="eyebrow">
                <?= htmlspecialchars($producto['categoria']) ?>
            </p>

            <h1><?= htmlspecialchars($producto['nombre']) ?></h1>

            <p class="detail-brand">
                Marca:
                <strong><?= htmlspecialchars($producto['marca']) ?></strong>
            </p>

            <p>
                Modelo:
                <?= htmlspecialchars($producto['modelo']) ?>
            </p>

            <p class="detail-rating">
                <span aria-hidden="true">★</span>
                <?= $producto['ranking'] ?>/5
                <span class="muted-text">· Valoración de ejemplo</span>
            </p>

            <p class="detail-price">
                $<?= number_format($producto['precio'], 0, ',', '.') ?>
            </p>

            <h2>Descripción</h2>

            <p class="detail-description">
                <?= htmlspecialchars($producto['descripcion']) ?>
            </p>

            <a class="button button-primary"
               href="<?= BASE_URL ?>/productos.php">
                Seguir explorando
            </a>

        </div>

    </section>

    <section class="reviews-section">

        <div class="section-heading">
            <p class="eyebrow">Experiencias de clientes</p>
            <h2>Comentarios y valoraciones</h2>
        </div>

        <?php if (count($comentariosAprobados) > 0): ?>

            <div class="reviews-list">

                <?php foreach ($comentariosAprobados as $comentario): ?>

                    <article class="review-card">

                        <div class="review-heading">
                            <h3><?= htmlspecialchars($comentario['nombre']) ?></h3>

                            <time>
                                <?= htmlspecialchars($comentario['fecha']) ?>
                            </time>
                        </div>

                        <p class="review-rating"
                           aria-label="Valoración <?= $comentario['ranking'] ?> de 5">
                            <span aria-hidden="true">★</span>
                            <?= $comentario['ranking'] ?>/5
                        </p>

                        <p><?= htmlspecialchars($comentario['texto']) ?></p>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p>Todavía no hay comentarios aprobados para este producto.</p>

        <?php endif; ?>

    </section>

    <section class="review-form-section">

        <div class="section-heading">
            <p class="eyebrow">Tu opinión cuenta</p>
            <h2>Dejá tu comentario</h2>
            <p>Los comentarios se mostrarán una vez aprobados.</p>
        </div>

        <form id="review-form" class="site-form">

            <div class="form-field">
                <label for="review-email">Correo electrónico</label>
                <input
                    type="email"
                    id="review-email"
                    name="email"
                    autocomplete="email"
                    placeholder="nombre@ejemplo.com"
                    required>
            </div>

            <div class="form-field">
                <label for="review-rating">Tu valoración</label>
                <select id="review-rating" name="ranking" required>
                    <option value="">Seleccioná una valoración</option>
                    <option value="1">1 - Muy malo</option>
                    <option value="2">2 - Malo</option>
                    <option value="3">3 - Regular</option>
                    <option value="4">4 - Muy bueno</option>
                    <option value="5">5 - Excelente</option>
                </select>
            </div>

            <div class="form-field">
                <label for="review-comment">Comentario</label>
                <textarea
                    id="review-comment"
                    name="comentario"
                    rows="5"
                    minlength="5"
                    maxlength="1000"
                    placeholder="Contanos tu experiencia..."
                    required></textarea>
            </div>

            <button type="submit" class="button button-primary">
                Enviar comentario
            </button>

            <p id="review-message" class="form-message"
               role="status" hidden></p>

        </form>

    </section>

    <script src="<?= BASE_URL ?>/assets/js/detalle.js" defer></script>

<?php endif; ?>

<?php require_once __DIR__ . '/includes/public/footer.php'; ?>