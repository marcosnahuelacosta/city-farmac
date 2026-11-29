<?php
require_once __DIR__ . '/models/ProductoModel.php';
require_once __DIR__ . '/models/ComentarioModel.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$productoModel   = new ProductoModel();
$comentarioModel = new ComentarioModel();

$producto = $id ? $productoModel->obtenerDetallePublico($id) : null;

if (!$producto) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$comentariosAprobados = $comentarioModel->listarAprobadosPorProducto((int)$producto['id_productos']);
$rankingPromedio      = round((float)$producto['ranking_promedio'], 1);
$totalReviews         = (int)$producto['total_reviews'];

$imgSrc = str_starts_with($producto['imagen'], 'http')
    ? $producto['imagen']
    : BASE_URL . '/' . ltrim($producto['imagen'], '/');

$pageTitle = $producto['nombre'];
require_once __DIR__ . '/includes/public/header.php';
?>

<nav class="breadcrumbs" aria-label="Ruta de navegación">
    <a href="<?= BASE_URL ?>/index.php">Inicio</a>
    <span aria-hidden="true">/</span>
    <a href="<?= BASE_URL ?>/productos.php">Productos</a>
    <?php if (!empty($producto['categoria_padre_nombre'])): ?>
        <span aria-hidden="true">/</span>
        <a href="<?= BASE_URL ?>/productos.php?categoria=<?= (int)$producto['padre_id'] ?>">
            <?= htmlspecialchars($producto['categoria_padre_nombre']) ?>
        </a>
    <?php endif; ?>
    <span aria-hidden="true">/</span>
    <a href="<?= BASE_URL ?>/productos.php?categoria=<?= (int)$producto['subcategoria_id'] ?>">
        <?= htmlspecialchars($producto['categoria_nombre']) ?>
    </a>
    <span aria-hidden="true">/</span>
    <span><?= htmlspecialchars($producto['nombre']) ?></span>
</nav>

<section class="product-detail">

    <div class="detail-image">
        <img src="<?= htmlspecialchars($imgSrc) ?>" 
             alt="<?= htmlspecialchars($producto['nombre']) ?>">
    </div>

    <div class="detail-info">

        <p class="eyebrow">
            <?= $producto['categoria_padre_nombre'] ? htmlspecialchars($producto['categoria_padre_nombre'] . ' · ') : '' ?>
            <?= htmlspecialchars($producto['categoria_nombre']) ?>
        </p>

        <h1><?= htmlspecialchars($producto['nombre']) ?></h1>

        <p class="detail-brand">
            Marca:
            <strong><?= htmlspecialchars($producto['marca_nombre']) ?></strong>
        </p>

        <p>
            Modelo:
            <?= htmlspecialchars($producto['modelo']) ?>
        </p>

        <p class="detail-rating">
            <span aria-hidden="true">★</span>
            <?php if ($totalReviews > 0): ?>
                <?= $rankingPromedio ?>/5
                <span class="muted-text">· Basado en <?= $totalReviews ?> opinión(es) aprobada(s)</span>
            <?php else: ?>
                Sin valoraciones todavía
            <?php endif; ?>
        </p>

        <p class="detail-price">
            $<?= number_format((float)$producto['precio'], 0, ',', '.') ?>
        </p>

        <h2>Descripción</h2>

        <p class="detail-description">
            <?= nl2br(htmlspecialchars($producto['descripcion'])) ?>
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
                <?php
                // Mostrar parte local del email como identificador del autor
                $autor = explode('@', $comentario['email'])[0];
                ?>

                <article class="review-card">

                    <div class="review-heading">
                        <h3><?= htmlspecialchars($autor) ?></h3>

                        <time datetime="<?= htmlspecialchars($comentario['fecha_creacion']) ?>">
                            <?= date('d/m/Y', strtotime($comentario['fecha_creacion'])) ?>
                        </time>
                    </div>

                    <p class="review-rating"
                       aria-label="Valoración <?= (int)$comentario['ranking'] ?> de 5">
                        <span aria-hidden="true">★</span>
                        <?= (int)$comentario['ranking'] ?>/5
                    </p>

                    <p><?= nl2br(htmlspecialchars($comentario['comentario'])) ?></p>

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
        <p>Los comentarios se mostrarán una vez aprobados por moderación (funcionalidad de envío público en Instancia 3).</p>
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

<?php require_once __DIR__ . '/includes/public/footer.php'; ?>