<?php
require_once __DIR__ . '/models/ProductoModel.php';
require_once __DIR__ . '/models/CategoriaModel.php';
require_once __DIR__ . '/models/MarcaModel.php';

$productoModel  = new ProductoModel();
$categoriaModel = new CategoriaModel();
$marcaModel     = new MarcaModel();

$categoriaId = isset($_GET['categoria']) && is_numeric($_GET['categoria']) ? (int)$_GET['categoria'] : null;
$marcaId     = isset($_GET['marca']) && is_numeric($_GET['marca']) ? (int)$_GET['marca'] : null;
$orden       = $_GET['orden'] ?? 'ranking';

$ordenesValidos = ['ranking', 'precio_asc', 'precio_desc', 'nombre_asc'];
if (!in_array($orden, $ordenesValidos, true)) {
    $orden = 'ranking';
}

$categoriasMenu = $categoriaModel->obtenerMenuPublico();
$marcasActivas  = $marcaModel->listarActivas();
$productos      = $productoModel->listarPublico($categoriaId, $marcaId, $orden);

$pageTitle = 'Catálogo de productos';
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

        <a href="<?= BASE_URL ?>/productos.php<?= $marcaId ? '?marca=' . $marcaId : '' ?>"
           class="category-filter <?= $categoriaId === null ? 'active' : '' ?>"
           style="display:block; text-decoration:none;">
            Todas las categorías
        </a>

        <?php foreach ($categoriasMenu as $cat): ?>
            <?php
            $esPadreActivo = ($categoriaId === (int)$cat['id_categoria']);
            $tieneHijaActiva = false;
            foreach ($cat['subcategorias'] as $sub) {
                if ($categoriaId === (int)$sub['id_categoria']) {
                    $tieneHijaActiva = true;
                    break;
                }
            }
            ?>
            <details class="category-group" <?= ($esPadreActivo || $tieneHijaActiva) ? 'open' : '' ?>>
                <summary>
                    <?= htmlspecialchars($cat['nombre']) ?>
                </summary>

                <a href="<?= BASE_URL ?>/productos.php?categoria=<?= (int)$cat['id_categoria'] ?><?= $marcaId ? '&marca=' . $marcaId : '' ?>&orden=<?= urlencode($orden) ?>"
                   class="category-filter <?= $esPadreActivo ? 'active' : '' ?>"
                   style="display:block; text-decoration:none;">
                    Ver toda la categoría
                </a>

                <?php foreach ($cat['subcategorias'] as $sub): ?>
                    <a href="<?= BASE_URL ?>/productos.php?categoria=<?= (int)$sub['id_categoria'] ?><?= $marcaId ? '&marca=' . $marcaId : '' ?>&orden=<?= urlencode($orden) ?>"
                       class="subcategory-filter <?= ($categoriaId === (int)$sub['id_categoria']) ? 'active' : '' ?>"
                       style="display:block; text-decoration:none;">
                        <?= htmlspecialchars($sub['nombre']) ?>
                    </a>
                <?php endforeach; ?>
            </details>
        <?php endforeach; ?>
    </aside>

    <section class="catalog-content">

        <form method="GET" action="<?= BASE_URL ?>/productos.php" class="catalog-toolbar">
            <?php if ($categoriaId !== null): ?>
                <input type="hidden" name="categoria" value="<?= $categoriaId ?>">
            <?php endif; ?>

            <div class="catalog-filter">
                <label for="filter-brand">Filtrar por marca</label>

                <select id="filter-brand" name="marca" onchange="this.form.submit()">
                    <option value="">Todas las marcas</option>

                    <?php foreach ($marcasActivas as $marca): ?>
                        <option value="<?= (int)$marca['id_marcas'] ?>" <?= ($marcaId === (int)$marca['id_marcas']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($marca['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="catalog-filter">
                <label for="sort-products">Ordenar por</label>

                <select id="sort-products" name="orden" onchange="this.form.submit()">
                    <option value="ranking" <?= $orden === 'ranking' ? 'selected' : '' ?>>Destacados y mejor ranking</option>
                    <option value="precio_asc" <?= $orden === 'precio_asc' ? 'selected' : '' ?>>Precio: menor a mayor</option>
                    <option value="precio_desc" <?= $orden === 'precio_desc' ? 'selected' : '' ?>>Precio: mayor a menor</option>
                    <option value="nombre_asc" <?= $orden === 'nombre_asc' ? 'selected' : '' ?>>Nombre: A-Z</option>
                </select>
            </div>

            <?php if ($categoriaId !== null || $marcaId !== null): ?>
                <div class="catalog-filter" style="display:flex; align-items:flex-end;">
                    <a href="<?= BASE_URL ?>/productos.php" class="button button-outline">Limpiar filtros</a>
                </div>
            <?php endif; ?>
        </form>

        <p id="results-count" class="results-count" aria-live="polite">
            Mostrando <?= count($productos) ?> producto(s)
        </p>

        <?php if (empty($productos)): ?>
            <div class="empty-state">
                <span aria-hidden="true">🔎</span>
                <h2>No hay productos para mostrar</h2>
                <p>Probá con otra categoría o marca.</p>

                <a href="<?= BASE_URL ?>/productos.php" class="button button-primary">
                    Limpiar filtros
                </a>
            </div>
        <?php else: ?>
            <div class="products-grid catalog-grid" id="products-grid">

                <?php foreach ($productos as $producto): ?>
                    <?php
                    $imgSrc = str_starts_with($producto['imagen'], 'http')
                        ? $producto['imagen']
                        : BASE_URL . '/' . ltrim($producto['imagen'], '/');
                    $rankingPromedio = round((float)$producto['ranking_promedio'], 1);
                    ?>

                    <article class="product-card catalog-product">

                        <a class="product-image"
                           href="<?= BASE_URL ?>/producto.php?id=<?= (int)$producto['id_productos'] ?>"
                           aria-label="Ver <?= htmlspecialchars($producto['nombre']) ?>">

                            <img src="<?= htmlspecialchars($imgSrc) ?>" 
                                 alt="<?= htmlspecialchars($producto['nombre']) ?>"
                                 loading="lazy">
                        </a>

                        <div class="product-info">

                            <?php if ((int)$producto['destacado'] === 1): ?>
                                <span class="featured-label">Destacado</span>
                            <?php endif; ?>

                            <p class="product-brand">
                                <?= htmlspecialchars($producto['marca_nombre']) ?>
                            </p>

                            <h3>
                                <a href="<?= BASE_URL ?>/producto.php?id=<?= (int)$producto['id_productos'] ?>">
                                    <?= htmlspecialchars($producto['nombre']) ?>
                                </a>
                            </h3>

                            <p class="product-category">
                                <?= $producto['categoria_padre_nombre'] ? htmlspecialchars($producto['categoria_padre_nombre'] . ' · ') : '' ?>
                                <?= htmlspecialchars($producto['categoria_nombre']) ?>
                            </p>

                            <p class="product-rating"
                               aria-label="Puntuación <?= $rankingPromedio ?> de 5">
                                <span aria-hidden="true">★</span>
                                <?= $rankingPromedio > 0 ? $rankingPromedio . '/5' : 'Sin valoraciones' ?>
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
        <?php endif; ?>

    </section>

</div>

<?php require_once __DIR__ . '/includes/public/footer.php'; ?>