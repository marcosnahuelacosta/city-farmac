<?php

$pageTitle = 'Inicio';

$productos = [
    [
        'id' => 1,
        'nombre' => 'Proteína Whey',
        'marca' => 'ENA',
        'precio' => 42500,
        'ranking' => 5,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/243161-1200-auto?v=638211442368130000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 2,
        'nombre' => 'Agua micelar',
        'marca' => 'Dermaglós',
        'precio' => 12800,
        'ranking' => 4,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/287289-1200-auto?v=639038376102700000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 3,
        'nombre' => 'Paleta de sombras',
        'marca' => 'Maybelline',
        'precio' => 28900,
        'ranking' => 5,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/183526-1200-auto?v=636861739116300000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 4,
        'nombre' => 'Perfume clásico',
        'marca' => 'Importado',
        'precio' => 56000,
        'ranking' => 4,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/298755-1200-auto?v=639231721794670000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 5,
        'nombre' => 'Crema hidratante',
        'marca' => 'Nivea',
        'precio' => 15700,
        'ranking' => 4,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/253279-1200-auto?v=638465524078670000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 6,
        'nombre' => 'Protector solar',
        'marca' => 'Dermaglós',
        'precio' => 22100,
        'ranking' => 5,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/250027-1200-auto?v=638373853079000000&width=1200&height=auto&aspect=true'
    ]
];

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
        <h2>Categorías recomendadas</h2>
    </div>

    <div class="categories-grid">
        <a class="category-card"
           href="<?= BASE_URL ?>/productos.php">
            <span aria-hidden="true">💊</span>
            <h3>Medicamentos</h3>
        </a>

        <a class="category-card"
           href="<?= BASE_URL ?>/productos.php">
            <span aria-hidden="true">🧴</span>
            <h3>Fragancias</h3>
        </a>

        <a class="category-card"
           href="<?= BASE_URL ?>/productos.php">
            <span aria-hidden="true">🩹</span>
            <h3>Primeros auxilios</h3>
        </a>

        <a class="category-card"
           href="<?= BASE_URL ?>/productos.php">
            <span aria-hidden="true">🧼</span>
            <h3>Higiene personal</h3>
        </a>

        <a class="category-card"
           href="<?= BASE_URL ?>/productos.php">
            <span aria-hidden="true">💄</span>
            <h3>Cosméticos</h3>
        </a>

        <a class="category-card"
           href="<?= BASE_URL ?>/productos.php">
            <span aria-hidden="true">💇</span>
            <h3>Cuidado capilar</h3>
        </a>
    </div>
</section>

<section class="products-section">
    <div class="section-heading">
        <p class="eyebrow">Los favoritos</p>
        <h2>Nuestros productos destacados</h2>
        <p>Descubrí los productos preferidos de nuestros clientes.</p>
    </div>

    <div class="products-grid">

        <?php foreach ($productos as $producto): ?>

            <article class="product-card">

                <a class="product-image"
                   href="<?= BASE_URL ?>/producto.php?id=<?= $producto['id'] ?>"
                   aria-label="Ver <?= htmlspecialchars($producto['nombre']) ?>">
                    <img src="<?= htmlspecialchars($producto['imagen']) ?>" 
                         alt="<?= htmlspecialchars($producto['nombre']) ?>"
                         loading="lazy">
                </a>

                <div class="product-info">

                    <p class="product-brand">
                        <?= htmlspecialchars($producto['marca']) ?>
                    </p>

                    <h3>
                        <a href="<?= BASE_URL ?>/producto.php?id=<?= $producto['id'] ?>">
                            <?= htmlspecialchars($producto['nombre']) ?>
                        </a>
                    </h3>

                    <p class="product-rating"
                       aria-label="Puntuación: <?= $producto['ranking'] ?> de 5">
                        <span aria-hidden="true">★</span>
                        <?= $producto['ranking'] ?>/5
                    </p>

                    <p class="product-price">
                        $<?= number_format(
                            $producto['precio'],
                            0,
                            ',',
                            '.'
                        ) ?>
                    </p>

                    <a class="button button-outline"
                       href="<?= BASE_URL ?>/producto.php?id=<?= $producto['id'] ?>">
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