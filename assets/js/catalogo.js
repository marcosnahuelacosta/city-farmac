
document.addEventListener('DOMContentLoaded', function () {

    const grid = document.getElementById('products-grid');
    const brandSelect = document.getElementById('filter-brand');
    const sortSelect = document.getElementById('sort-products');
    const resultsCount = document.getElementById('results-count');
    const emptyState = document.getElementById('empty-state');
    const resetButton = document.getElementById('reset-filters');

    const products = Array.from(
        grid.querySelectorAll('.catalog-product')
    );

    const categoryButtons = document.querySelectorAll(
        '.category-filter'
    );

    const subcategoryButtons = document.querySelectorAll(
        '.subcategory-filter'
    );

    let selectedCategory = 'todas';
    let selectedSubcategory = 'todas';

    function filterProducts() {

        const selectedBrand = brandSelect.value;
        const visibleProducts = [];

        products.forEach(function (product) {

            const brand = product.dataset.brand;
            const category = product.dataset.category;
            const subcategory = product.dataset.subcategory;

            let showProduct = true;

            if (
                selectedBrand !== 'todas' &&
                brand !== selectedBrand
            ) {
                showProduct = false;
            }

            if (
                selectedCategory !== 'todas' &&
                category !== selectedCategory
            ) {
                showProduct = false;
            }

            if (
                selectedSubcategory !== 'todas' &&
                subcategory !== selectedSubcategory
            ) {
                showProduct = false;
            }

            product.hidden = !showProduct;

            if (showProduct) {
                visibleProducts.push(product);
            }
        });

        sortProducts(visibleProducts);

        resultsCount.textContent =
            'Mostrando ' + visibleProducts.length +
            (visibleProducts.length === 1
                ? ' producto'
                : ' productos');

        emptyState.hidden = visibleProducts.length !== 0;
        grid.hidden = visibleProducts.length === 0;
    }

    function sortProducts(visibleProducts) {

        const sortOption = sortSelect.value;

        visibleProducts.sort(function (a, b) {

            const nameA = a.dataset.name.toLowerCase();
            const nameB = b.dataset.name.toLowerCase();

            const rankingA = Number(a.dataset.ranking);
            const rankingB = Number(b.dataset.ranking);

            const featuredA = Number(a.dataset.featured);
            const featuredB = Number(b.dataset.featured);

            if (sortOption === 'destacados') {

                if (featuredA !== featuredB) {
                    return featuredB - featuredA;
                }

                return nameA.localeCompare(nameB, 'es');
            }

            if (sortOption === 'ranking') {
                return rankingB - rankingA;
            }

            if (sortOption === 'az') {
                return nameA.localeCompare(nameB, 'es');
            }

            if (sortOption === 'za') {
                return nameB.localeCompare(nameA, 'es');
            }

            return 0;
        });

        visibleProducts.forEach(function (product) {
            grid.appendChild(product);
        });
    }

    categoryButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            selectedCategory = button.dataset.category;
            selectedSubcategory = 'todas';

            categoryButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');

            subcategoryButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            filterProducts();
        });
    });

    subcategoryButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            selectedSubcategory = button.dataset.subcategory;
            selectedCategory = 'todas';

            categoryButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            subcategoryButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');

            filterProducts();
        });
    });

    brandSelect.addEventListener('change', filterProducts);
    sortSelect.addEventListener('change', filterProducts);

    resetButton.addEventListener('click', function () {

        brandSelect.value = 'todas';
        sortSelect.value = 'destacados';

        selectedCategory = 'todas';
        selectedSubcategory = 'todas';

        categoryButtons.forEach(function (item) {
            item.classList.remove('active');
        });

        subcategoryButtons.forEach(function (item) {
            item.classList.remove('active');
        });

        document.querySelector(
            '.category-filter[data-category="todas"]'
        ).classList.add('active');

        filterProducts();
    });

    filterProducts();

});
