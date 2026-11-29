<?php
require_once __DIR__ . '/models/ProductoModel.php';
require_once __DIR__ . '/models/CategoriaModel.php';

$productoModel  = new ProductoModel();$categoriaModel = new CategoriaModel();

$productos =$productoModel->obtenerDestacadosHome();
$categoriasMenu =$categoriaModel->obtenerMenuPublico();

$pageTitle = 'Inicio';
require_once __DIR__ . '/includes/public/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">Cuidamos de vos</p>

        <h1>Todo lo que necesitás, cerca tuyo.</h1>

        <p>
            Encontrá tus productos favoritos de farmacia,
            cuidado personal y perfumería.
        </p>

        <a class="button button-primary"
           href="<?= BASE_URL ?>/productos.php">
            Ver productos
        </a>
    </div>

    <div class="hero-decoration" aria-hidden="true">
        <span>💊</span>
        <span>🧴</span>
        <span>🩹</span>
    </div>
</section>

<section class="categories-section">
    <div class="section-heading">
        <p class="eyebrow">Descubrí</p>
        <h2>Categorías principales</h2>
    </div>

    <div class="categories-grid">
        <?php foreach ($categoriasMenu as$cat): ?>
            <a class="category-card"
               href="<?= BASE_URL ?>/productos.php?categoria=<?= (int)$cat['id_categoria'] ?>">
                <span aria-hidden="true">🧴</span>
                <h3><?= htmlspecialchars($cat['nombre']) ?></h3>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="products-section">
    <div class="section-heading">
        <p class="eyebrow">Los favoritos</p>
        <h2>Nuestros productos destacados</h2>
        <p>Descubrí los productos preferidos de nuestros clientes.</p>
    </div>

    <div class="products-grid">

        <?php foreach ($productos as$producto): ?>
            <?php
            $imgSrc = str_starts_with($producto['imagen'], 'http')
                ? $producto['imagen']
                : BASE_URL . '/' . ltrim($producto['imagen'], '/');
            $rankingPromedio = round((float)$producto['ranking_promedio'], 1);
            ?>

            <article class="product-card">

                <a class="product-image"
                   href="<?= BASE_URL ?>/producto.php?id=<?= (int)$producto['id_productos'] ?>"
                   aria-label="Ver <?= htmlspecialchars($producto['nombre']) ?>">
                    <img src="<?= htmlspecialchars($imgSrc) ?>" 
                         alt="<?= htmlspecialchars($producto['nombre']) ?>"
                         loading="lazy">
                </a>

                <div class="product-info">

                    <p class="product-brand">
                        <?= htmlspecialchars($producto['marca_nombre']) ?>
                    </p>

                    <h3>
                        <a href="<?= BASE_URL ?>/producto.php?id=<?= (int)$producto['id_productos'] ?>">
                            <?= htmlspecialchars($producto['nombre']) ?>
                        </a>
                    </h3>

                    <p class="product-rating"
                       aria-label="Puntuación: <?= $rankingPromedio ?> de 5">
                        <span aria-hidden="true">★</span>
                        <?= $rankingPromedio > 0 ?$rankingPromedio . '/5' : 'Sin valoraciones' ?>
                    </p>

                    <p class="product-price">
                        $<?= number_format((float)$producto['precio'], 0, ',', '.') ?>
                    </p>

                    <a class="button button-outline"
                       href="<?= BASE_URL ?>/producto.php?id=<?= (int)$producto['id_productos'] ?>">
                        Ver detalle
                    </a>

                </div>
            </article>

        <?php endforeach; ?>

    </div>

    <div class="section-action">
        <a class="button button-primary"
           href="<?= BASE_URL ?>/productos.php">
            Explorar catálogo
        </a>
    </div>
</section>

<section class="promo-banner">
    <div>
        <p class="eyebrow">Beneficios para vos</p>
        <h2>Encontrá tus próximos favoritos</h2>
        <p>Explorá el catálogo y descubrí más productos.</p>
    </div>

    <a class="button button-light"
       href="<?= BASE_URL ?>/productos.php">
        Ver catálogo
    </a>
</section>

<?php require_once __DIR__ . '/includes/public/footer.php'; ?>