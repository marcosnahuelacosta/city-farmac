<?php

$pageTitle = 'Catálogo de productos';

$productos = [
    [
        'id' => 1,
        'nombre' => 'Proteína Whey',
        'marca' => 'ENA',
        'categoria' => 'Suplementos',
        'subcategoria' => 'Nutrición deportiva',
        'precio' => 42500,
        'ranking' => 5,
        'destacado' => true,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/243161-1200-auto?v=638211442368130000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 2,
        'nombre' => 'Agua micelar',
        'marca' => 'Garnier',
        'categoria' => 'Cuidado personal',
        'subcategoria' => 'Limpieza facial',
        'precio' => 12800,
        'ranking' => 4,
        'destacado' => true,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/287289-1200-auto?v=639038376102700000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 3,
        'nombre' => 'Paleta de sombras',
        'marca' => 'Maybelline',
        'categoria' => 'Maquillaje',
        'subcategoria' => 'Ojos',
        'precio' => 28900,
        'ranking' => 5,
        'destacado' => false,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/183526-1200-auto?v=636861739116300000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 4,
        'nombre' => 'EDP Cher Onyx',
        'marca' => 'Cher',
        'categoria' => 'Fragancias',
        'subcategoria' => 'Perfumes',
        'precio' => 56000,
        'ranking' => 4,
        'destacado' => true,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/298755-1200-auto?v=639231721794670000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 5,
        'nombre' => 'Crema hidratante',
        'marca' => 'Nivea',
        'categoria' => 'Cuidado personal',
        'subcategoria' => 'Cuidado facial',
        'precio' => 15700,
        'ranking' => 4,
        'destacado' => false,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/253279-1200-auto?v=638465524078670000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 6,
        'nombre' => 'Protector solar',
        'marca' => 'Nivea',
        'categoria' => 'Cuidado personal',
        'subcategoria' => 'Protección solar',
        'precio' => 22100,
        'ranking' => 5,
        'destacado' => true,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/250027-1200-auto?v=638373853079000000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 7,
        'nombre' => 'Shampoo Elvive',
        'marca' => 'Elvive',
        'categoria' => 'Cuidado capilar',
        'subcategoria' => 'Shampoo',
        'precio' => 9900,
        'ranking' => 3,
        'destacado' => false,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/243949-1200-auto?v=638230335442030000&width=1200&height=auto&aspect=true'
    ],
    [
        'id' => 8,
        'nombre' => 'Apósitos adhesivos',
        'marca' => 'Curitas',
        'categoria' => 'Primeros auxilios',
        'subcategoria' => 'Protección de heridas',
        'precio' => 3500,
        'ranking' => 4,
        'destacado' => false,
        'imagen' => 'https://farmacityar.vtexassets.com/arquivos/ids/221415-1200-auto?v=637852852496770000&width=1200&height=auto&aspect=true'
    ]
];

$categorias = [
    'Cuidado personal' => [
        'Cuidado facial',
        'Limpieza facial',
        'Protección solar'
    ],
    'Fragancias' => [
        'Perfumes'
    ],
    'Maquillaje' => [
        'Ojos'
    ],
    'Suplementos' => [
        'Nutrición deportiva'
    ],
    'Cuidado capilar' => [
        'Shampoo'
    ],
    'Primeros auxilios' => [
        'Protección de heridas'
    ]
];

$marcas = [];

foreach ($productos as $producto) {
    $marcas[] = $producto['marca'];
}

$marcas = array_unique($marcas);
sort($marcas);

require_once __DIR__ . '/includes/public/header.php';

?>

<section class="catalog-header">
    <p class="eyebrow">City Farmac</p>
    <h1>Todos nuestros productos</h1>
    <p>
        Explorá nuestro catálogo y encontrá lo que necesitás.
    </p>
</section>

<div class="catalog-layout">

    <aside class="catalog-sidebar">
        <h2>Categorías</h2>

        <button
            type="button"
            class="category-filter active"
            data-category="todas">
            Todas las categorías
        </button>

        <?php foreach ($categorias as $categoria => $subcategorias): ?>

            <details class="category-group">
                <summary>
                    <?= htmlspecialchars($categoria) ?>
                </summary>

                <button
                    type="button"
                    class="category-filter"
                    data-category="<?= htmlspecialchars($categoria) ?>">
                    Ver toda la categoría
                </button>

                <?php foreach ($subcategorias as $subcategoria): ?>

                    <button
                        type="button"
                        class="subcategory-filter"
                        data-subcategory="<?= htmlspecialchars($subcategoria) ?>">
                        <?= htmlspecialchars($subcategoria) ?>
                    </button>

                <?php endforeach; ?>
            </details>

        <?php endforeach; ?>
    </aside>

    <section class="catalog-content">

        <div class="catalog-toolbar">

            <div class="catalog-filter">
                <label for="filter-brand">Filtrar por marca</label>

                <select id="filter-brand">
                    <option value="todas">Todas las marcas</option>

                    <?php foreach ($marcas as $marca): ?>
                        <option value="<?= htmlspecialchars($marca) ?>">
                            <?= htmlspecialchars($marca) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="catalog-filter">
                <label for="sort-products">Ordenar por</label>

                <select id="sort-products">
                    <option value="destacados">Destacados</option>
                    <option value="ranking">Ranking: mayor a menor</option>
                    <option value="az">Nombre: A-Z</option>
                    <option value="za">Nombre: Z-A</option>
                </select>
            </div>

        </div>

        <p id="results-count" class="results-count" aria-live="polite">
            Mostrando <?= count($productos) ?> productos
        </p>

        <div class="products-grid catalog-grid" id="products-grid">

            <?php foreach ($productos as $producto): ?>

                <article
                    class="product-card catalog-product"
                    data-id="<?= $producto['id'] ?>"
                    data-name="<?= htmlspecialchars($producto['nombre']) ?>"
                    data-brand="<?= htmlspecialchars($producto['marca']) ?>"
                    data-category="<?= htmlspecialchars($producto['categoria']) ?>"
                    data-subcategory="<?= htmlspecialchars($producto['subcategoria']) ?>"
                    data-ranking="<?= $producto['ranking'] ?>"
                    data-featured="<?= $producto['destacado'] ? '1' : '0' ?>">

                    <a
                        class="product-image"
                        href="<?= BASE_URL ?>/producto.php?id=<?= $producto['id'] ?>"
                        aria-label="Ver <?= htmlspecialchars($producto['nombre']) ?>">

                        <img 
                            src="<?= htmlspecialchars($producto['imagen']) ?>" 
                            alt="<?= htmlspecialchars($producto['nombre']) ?>"
                            loading="lazy">

                    </a>

                    <div class="product-info">

                        <?php if ($producto['destacado']): ?>
                            <span class="featured-label">Destacado</span>
                        <?php endif; ?>

                        <p class="product-brand">
                            <?= htmlspecialchars($producto['marca']) ?>
                        </p>

                        <h3>
                            <a href="<?= BASE_URL ?>/producto.php?id=<?= $producto['id'] ?>">
                                <?= htmlspecialchars($producto['nombre']) ?>
                            </a>
                        </h3>

                        <p class="product-category">
                            <?= htmlspecialchars($producto['categoria']) ?>
                        </p>

                        <p
                            class="product-rating"
                            aria-label="Puntuación <?= $producto['ranking'] ?> de 5">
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

                        <a
                            class="button button-outline"
                            href="<?= BASE_URL ?>/producto.php?id=<?= $producto['id'] ?>">
                            Ver detalle
                        </a>

                    </div>
                </article>

            <?php endforeach; ?>

        </div>

        <div id="empty-state" class="empty-state" hidden>
            <span aria-hidden="true">🔎</span>
            <h2>No hay productos para mostrar</h2>
            <p>Probá con otra categoría o marca.</p>

            <button
                type="button"
                id="reset-filters"
                class="button button-primary">
                Limpiar filtros
            </button>
        </div>

    </section>

</div>

<script src="<?= BASE_URL ?>/assets/js/catalogo.js" defer></script>

<?php require_once __DIR__ . '/includes/public/footer.php'; ?>