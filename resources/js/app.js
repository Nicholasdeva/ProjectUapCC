document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('[data-product-search]');
    const categoryFilter = document.querySelector('[data-category-filter]');
    const productRows = Array.from(document.querySelectorAll('[data-product-row]'));
    const noResults = document.querySelector('[data-no-results]');
    const visibleCount = document.querySelector('[data-visible-count]');

    if (!searchInput || !categoryFilter || productRows.length === 0) {
        return;
    }

    const filterProducts = () => {
        const searchTerm = searchInput.value.trim().toLocaleLowerCase();
        const selectedCategory = categoryFilter.value;
        let visibleRows = 0;

        productRows.forEach((row) => {
            const matchesSearch = row.dataset.search.includes(searchTerm);
            const matchesCategory = selectedCategory === '' || row.dataset.category === selectedCategory;
            const isVisible = matchesSearch && matchesCategory;

            row.hidden = !isVisible;
            visibleRows += Number(isVisible);
        });

        if (noResults) {
            noResults.hidden = visibleRows !== 0;
        }

        if (visibleCount) {
            visibleCount.textContent = String(visibleRows);
        }
    };

    searchInput.addEventListener('input', filterProducts);
    categoryFilter.addEventListener('change', filterProducts);
});
