const pageSize = 10;

document.querySelectorAll('[data-pagination-container]').forEach(container => {
    const list = container.querySelector('[data-pagination-list]');
    const pagination = container.querySelector('[data-pagination-controls]');

    if (!list || !pagination) {
        return;
    }

    let items = [...list.children].filter(item => item.hasAttribute('data-pagination-item'));
    let currentPage = 1;
    const table = list.closest('table');

    table?.addEventListener('table:sorted', () => {
        items = [...list.children].filter(item => item.hasAttribute('data-pagination-item'));
        currentPage = 1;
        renderPage();
    });

    function renderPagination(pageCount) {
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
        const pageCount = Math.ceil(items.length / pageSize);
        const start = (currentPage - 1) * pageSize;
        const visibleItems = new Set(items.slice(start, start + pageSize));

        for (const item of items) {
            item.hidden = !visibleItems.has(item);
        }

        renderPagination(pageCount);
    }

    renderPage();
});
