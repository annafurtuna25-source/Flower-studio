document.addEventListener("DOMContentLoaded", function () {

    const grid = document.getElementById("productsGrid");

    if (!grid) return;

    const loading = document.getElementById("catalogLoading");
    const errorBox = document.getElementById("catalogError");
    const errorMessage = document.getElementById("catalogErrorMessage");
    const empty = document.getElementById("catalogEmpty");

    const search = document.getElementById("searchProducts");
    const category = document.getElementById("categoryFilter");
    const sort = document.getElementById("sortProducts");

    const count = document.getElementById("productsCount");
    const pagination = document.getElementById("catalogPagination");

    const prevPage = document.getElementById("prevPage");
    const nextPage = document.getElementById("nextPage");
    const pageInfo = document.getElementById("pageInfo");

    const retry = document.getElementById("retryProducts");
    const filterButtons = document.querySelectorAll(".filter-btn");

    let currentPage = 1;
    let totalPages = 1;
    let priceFilter = "all";
    let products = [];
    let requestId = 0;

    const limit = 6;

    // Protejarea textului afisat in HTML

    function escapeHtml(value) {

        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");

    }

    // Validarea adresei imaginii

    function safeImage(value) {

        if (!value) return "";

        try {

            const url = new URL(value, window.location.href);

            if (["http:", "https:"].includes(url.protocol)) {
                return escapeHtml(url.href);
            }

        } catch (error) {
            return "";
        }

        return "";

    }

    // Crearea cardului unui produs

    function createProductCard(product) {

        const id = Number(product.id_produs);
        const price = Number(product.pret_lei);
        const stock = Number(product.stoc);
        const image = safeImage(product.imagine);

        return `
            <article class="product-card" data-price="${price}">

                <div class="product-image">

                    ${Number(product.recomandat) === 1
                        ? `<span class="product-badge">
                               Recomandat
                           </span>`
                        : ""
                    }

                    <a href="produs.php?id=${id}">

                        ${image
                            ? `<img src="${image}"
                                    alt="${escapeHtml(product.denumire)}"
                                    loading="lazy">`
                            : `<span>Imagine indisponibilă</span>`
                        }

                    </a>

                </div>

                <div class="product-info">

                    <h3>
                        <a href="produs.php?id=${id}">
                            ${escapeHtml(product.denumire)}
                        </a>
                    </h3>

                    <p>
                        ${escapeHtml(product.descriere)}
                    </p>

                    <p class="occasion">
                        ${escapeHtml(product.ocazie)}
                    </p>

                    <p class="price">
                        ${price.toFixed(2)} MDL
                    </p>

                    ${stock > 0
                        ? `<span class="stock">În stoc</span>`
                        : `<span class="out-of-stock">
                               Indisponibil
                           </span>`
                    }

                    <a href="produs.php?id=${id}"
                       class="btn product-detail-btn">
                        Vezi detalii
                    </a>

                </div>

            </article>
        `;

    }

    // Filtrarea dupa pret

    function matchesPrice(product) {

        const price = Number(product.pret_lei);

        switch (priceFilter) {

            case "under500":
                return price < 500;

            case "500to700":
                return price >= 500 && price <= 700;

            case "over700":
                return price > 700;

            default:
                return true;

        }

    }

    // Afisarea produselor si paginarea

    function renderProducts() {

        const filtered = products.filter(product => {

            return Number(product.activ) === 1
                && matchesPrice(product);

        });

        totalPages = Math.max(
            1,
            Math.ceil(filtered.length / limit)
        );

        currentPage = Math.min(currentPage, totalPages);

        const start = (currentPage - 1) * limit;

        const visibleProducts = filtered.slice(
            start,
            start + limit
        );

        grid.innerHTML = visibleProducts
            .map(createProductCard)
            .join("");

        count.textContent =
            "Produse găsite: " + filtered.length;

        empty.hidden = filtered.length !== 0;

        pagination.hidden = totalPages <= 1;

        pageInfo.textContent =
            `Pagina ${currentPage} din ${totalPages}`;

        prevPage.disabled = currentPage <= 1;

        nextPage.disabled = currentPage >= totalPages;

    }

    // Incarcarea categoriilor din API

    async function loadCategories() {

        const result = await FlowerAPI.getCategorii();

        const categories = Array.isArray(result)
            ? result
            : result.data;

        category.innerHTML =
            '<option value="">Toate categoriile</option>';

        categories.forEach(item => {

            if (Number(item.activa) !== 1) return;

            const option = document.createElement("option");

            option.value = item.id_categorie;
            option.textContent = item.denumire;

            category.appendChild(option);

        });

    }

    // Incarcarea produselor din API

    async function loadProducts() {

        const id = ++requestId;

        loading.hidden = false;
        errorBox.hidden = true;
        empty.hidden = true;
        pagination.hidden = true;

        grid.innerHTML = "";
        count.textContent = "";

        try {

            const params = {
                page: 1,
                limit: 10
            };

            if (search.value.trim()) {
                params.q = search.value.trim();
            }

            if (category.value) {
                params.categorie = category.value;
            }

            switch (sort.value) {

                case "name-asc":
                    params.sort = "denumire";
                    params.order = "asc";
                    break;

                case "name-desc":
                    params.sort = "denumire";
                    params.order = "desc";
                    break;

                case "price-asc":
                    params.sort = "pret_lei";
                    params.order = "asc";
                    break;

                case "price-desc":
                    params.sort = "pret_lei";
                    params.order = "desc";
                    break;

            }

            const result = await FlowerAPI.getProduse(params);

            if (id !== requestId) return;

            let allProducts = [...result.data];

            const pages = Number(
                result.pagination.total_pages
            );

            // Preluarea tuturor paginilor API
            // pentru filtrarea corecta dupa pret

            for (let page = 2; page <= pages; page++) {

                const nextResult = await FlowerAPI.getProduse({
                    ...params,
                    page: page
                });

                if (id !== requestId) return;

                allProducts.push(...nextResult.data);

            }

            products = allProducts;

            currentPage = 1;

            renderProducts();

        } catch (error) {

            if (id !== requestId) return;

            products = [];

            errorBox.hidden = false;

            errorMessage.textContent =
                "Produsele nu au putut fi încărcate. " +
                error.message;

        } finally {

            if (id === requestId) {
                loading.hidden = true;
            }

        }

    }

    // Cautarea produselor

    let searchTimer;

    search.addEventListener("input", function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(loadProducts, 350);

    });

    // Filtrarea dupa categorie

    category.addEventListener("change", loadProducts);

    // Sortarea produselor

    sort.addEventListener("change", loadProducts);

    // Filtrele de pret

    filterButtons.forEach(button => {

        button.addEventListener("click", function () {

            filterButtons.forEach(btn => {
                btn.classList.remove("active");
            });

            this.classList.add("active");

            priceFilter = this.dataset.filter;

            currentPage = 1;

            loadProducts();

        });

    });

    // Paginarea

    prevPage.addEventListener("click", function () {

        if (currentPage > 1) {

            currentPage--;

            renderProducts();

        }

    });

    nextPage.addEventListener("click", function () {

        if (currentPage < totalPages) {

            currentPage++;

            renderProducts();

        }

    });

    // Initializarea catalogului

    async function initCatalog() {

        loading.hidden = false;
        errorBox.hidden = true;

        try {

            await loadCategories();

            await loadProducts();

        } catch (error) {

            loading.hidden = true;
            errorBox.hidden = false;

            errorMessage.textContent =
                "Conectarea la API a eșuat. " +
                error.message;

        }

    }

    // Reincercarea conectarii

    retry.addEventListener("click", initCatalog);

    initCatalog();

});