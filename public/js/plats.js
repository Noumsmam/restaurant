const searchInput = document.getElementById('recherche-plat');
const categoryInput = document.getElementById('categorie-plat');
const rows = [...document.querySelectorAll('#plats-list tr')];
const table = document.querySelector('#plats-list')?.closest('table');
const resultCount = document.getElementById('result-count');
const emptyState = document.getElementById('empty-state');
const pagination = document.getElementById('plats-pagination');
const pageSize = 10;
const normalize = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
let filteredRows = rows;
let currentPage = 1;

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
    const start = (currentPage - 1) * pageSize;
    const visibleRows = new Set(filteredRows.slice(start, start + pageSize));

    for (const row of rows) {
        row.hidden = !visibleRows.has(row);
    }

    renderPagination();
}

function filterPlats() {
    const search = normalize(searchInput.value.trim());
    const categoryId = categoryInput.value;

    filteredRows = rows.filter(row => {
        const matchesSearch = normalize(row.dataset.search).includes(search);
        const matchesCategory = !categoryId || row.dataset.category === categoryId;
        return matchesSearch && matchesCategory;
    });

    currentPage = 1;
    resultCount.textContent = `${filteredRows.length} plat${filteredRows.length === 1 ? '' : 's'}`;
    emptyState.hidden = filteredRows.length > 0;
    renderPage();
}

searchInput.addEventListener('input', filterPlats);
categoryInput.addEventListener('change', filterPlats);
table?.addEventListener('table:sorted', () => {
    rows.splice(0, rows.length, ...table.tBodies[0].rows);
    filterPlats();
});
filterPlats();
