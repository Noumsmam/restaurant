const searchInput = document.getElementById('recherche-stock');
const emptyState = document.getElementById('stock-empty-state');
const pagination = document.querySelector('[data-pagination-controls]');
const rows = [...document.querySelectorAll('[data-pagination-list] [data-pagination-item]')];

if (searchInput && pagination) {
    const pageSize = 10;
    let filteredRows = rows;
    let currentPage = 1;

    const normalize = value => value
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase();

    function renderPagination() {
        const pageCount = Math.ceil(filteredRows.length / pageSize);
        pagination.replaceChildren();

        if (pageCount === 0) {
            return;
        }

        const addButton = (label, page, options = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = options.disabled ?? false;
            button.setAttribute('aria-label', options.ariaLabel ?? `Page ${page}`);

            if (options.current) {
                button.setAttribute('aria-current', 'page');
            }

            button.addEventListener('click', () => {
                currentPage = page;
                renderPage();
            });

            pagination.append(button);
        };

        addButton('Précédent', currentPage - 1, {
            disabled: currentPage === 1,
            ariaLabel: 'Page précédente'
        });

        for (let page = 1; page <= pageCount; page += 1) {
            addButton(String(page), page, { current: page === currentPage });
        }

        addButton('Suivant', currentPage + 1, {
            disabled: currentPage === pageCount,
            ariaLabel: 'Page suivante'
        });
    }

    function renderPage() {
        const pageCount = Math.ceil(filteredRows.length / pageSize);
        if (currentPage > pageCount) {
            currentPage = Math.max(1, pageCount);
        }

        const start = (currentPage - 1) * pageSize;
        const visibleRows = new Set(filteredRows.slice(start, start + pageSize));

        rows.forEach(row => {
            row.hidden = !visibleRows.has(row);
        });

        renderPagination();
    }

    function filterStock() {
        const search = normalize(searchInput.value.trim());

        filteredRows = rows.filter(row =>
            normalize(row.dataset.search || '').includes(search)
        );

        currentPage = 1;
        emptyState.hidden = filteredRows.length > 0;
        renderPage();
    }

    searchInput.addEventListener('input', filterStock);
    filterStock();
}
