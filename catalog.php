<?php

$pageTitle = 'Catalog - Flower Studio';

ob_start();
?>

<main>

    <section class="page-banner">

        <span class="eyebrow">FLOWER STUDIO COLLECTION</span>

        <h1>Catalog de buchete</h1>

        <p>Descoperă colecția noastră de flori și buchete.</p>

    </section>

    <section class="section">

        <div class="section-heading">

            <h2>Alege buchetul potrivit</h2>

            <p>Aranjamente florale pentru fiecare ocazie.</p>

        </div>

        <div class="catalog-controls">

            <input
                type="search"
                id="searchProducts"
                placeholder="Caută un buchet..."
            >

            <select id="categoryFilter">

                <option value="">Toate categoriile</option>

            </select>

            <select id="sortProducts">

                <option value="">Sortare implicită</option>
                <option value="name-asc">Denumire A–Z</option>
                <option value="name-desc">Denumire Z–A</option>
                <option value="price-asc">Preț crescător</option>
                <option value="price-desc">Preț descrescător</option>

            </select>

        </div>

        <div class="filters">

            <button class="filter-btn active" data-filter="all">
                Toate produsele
            </button>

            <button class="filter-btn" data-filter="under500">
                Sub 500 MDL
            </button>

            <button class="filter-btn" data-filter="500to700">
                500–700 MDL
            </button>

            <button class="filter-btn" data-filter="over700">
                Peste 700 MDL
            </button>

        </div>

        <div id="catalogLoading" class="catalog-state" role="status">
            Se încarcă produsele...
        </div>

        <div id="catalogError" class="catalog-state" hidden>

            <p id="catalogErrorMessage"></p>

            <button id="retryProducts" class="btn">
                Reîncearcă
            </button>

        </div>

        <div id="catalogEmpty" class="catalog-state" hidden>
            Nu au fost găsite produse.
        </div>

        <p id="productsCount" class="products-count"></p>

        <div class="products-grid" id="productsGrid"></div>

        <div id="catalogPagination" class="catalog-pagination" hidden>

            <button id="prevPage" class="btn">
                ← Anterior
            </button>

            <span id="pageInfo"></span>

            <button id="nextPage" class="btn">
                Următor →
            </button>

        </div>

    </section>

</main>

<?php

$content = ob_get_clean();

require __DIR__ . '/src/app/layout.php';

?>