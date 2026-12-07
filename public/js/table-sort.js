document.querySelectorAll('table[data-sortable]').forEach(table => {
    const body = table.tBodies[0];
    const buttons = [...table.querySelectorAll('.table-sort-button')];
    let activeButton = null;
    let direction = 1;

    if (!body || buttons.length === 0) {
        return;
    }

    const valueFor = (row, columnIndex, type) => {
        const cell = row.cells[columnIndex] ?? row.cells[0];
        if (!cell) {
            return type === 'text' ? '' : 0;
        }
        const input = cell.querySelector('input, select, textarea');
        const value = (input ? input.value : cell.textContent).trim();

        if (type === 'number') {
            return Number(value.replace(/[^\d.-]/g, ''));
        }

        if (type === 'date') {
            return Date.parse(value.replace(' ', 'T'));
        }

        return value;
    };

    buttons.forEach(button => {
        button.addEventListener('click', () => {
            const header = button.closest('th');
            const columnIndex = header.cellIndex;
            const type = button.dataset.sortType ?? 'text';

            if (activeButton === button) {
                direction *= -1;
            } else {
                activeButton = button;
                direction = 1;
            }

            const rows = [...body.rows];
            rows.sort((left, right) => {
                const leftValue = valueFor(left, columnIndex, type);
                const rightValue = valueFor(right, columnIndex, type);
                let comparison;

                if (type === 'number' || type === 'date') {
                    comparison = leftValue - rightValue;
                    if (Number.isNaN(comparison)) {
                        comparison = 0;
                    }
                } else {
                    comparison = leftValue.localeCompare(rightValue, 'fr', {
                        numeric: true,
                        sensitivity: 'base'
                    });
                }

                return comparison * direction;
            });

            for (const row of rows) {
                body.append(row);
            }

            for (const sortableButton of buttons) {
                const sortableHeader = sortableButton.closest('th');
                sortableHeader.removeAttribute('aria-sort');
                sortableButton.dataset.sortDirection = '';
            }

            header.setAttribute('aria-sort', direction === 1 ? 'ascending' : 'descending');
            button.dataset.sortDirection = direction === 1 ? 'ascending' : 'descending';
            table.dispatchEvent(new Event('table:sorted'));
        });
    });
});
