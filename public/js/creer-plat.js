const ingredientList = document.getElementById('ingredients-plat');
const ingredientTemplate = document.getElementById('ingredient-row-template');
const initialIngredients = JSON.parse(
    document.getElementById('ingredients-initiaux').textContent
);
let nextIngredientIndex = 0;

function addIngredientRow(values = {}) {
    const row = ingredientTemplate.content.firstElementChild.cloneNode(true);
    const index = nextIngredientIndex++;
    const ingredientSelect = row.querySelector('[data-name="id_ingredient"]');
    const quantityInput = row.querySelector('[data-name="quantite"]');
    const ingredientLabel = row.querySelector('[data-label="ingredient"]');
    const quantityLabel = row.querySelector('[data-label="quantite"]');
    const unitLabel = row.querySelector('[data-unite]');
    const unitError = row.querySelector('[data-unit-error]');
    let unitRequest;

    ingredientSelect.name = `ingredients[${index}][id_ingredient]`;
    ingredientSelect.id = `ingredient-${index}`;
    ingredientLabel.htmlFor = ingredientSelect.id;
    quantityInput.name = `ingredients[${index}][quantite]`;
    quantityInput.id = `quantite-ingredient-${index}`;
    quantityLabel.htmlFor = quantityInput.id;
    ingredientSelect.value = values.id_ingredient ?? '';
    quantityInput.value = values.quantite ?? '';

    const updateUnit = async () => {
        unitRequest?.abort();
        unitLabel.textContent = '';
        unitError.textContent = '';
        unitError.hidden = true;

        if (ingredientSelect.value === '') {
            return;
        }

        unitRequest = new AbortController();
        try {
            const response = await fetch(
                `/api/ingredients/${encodeURIComponent(ingredientSelect.value)}/unite`,
                {
                    headers: { Accept: 'application/json' },
                    signal: unitRequest.signal,
                }
            );
            const data = await response.json();

            if (data === null || typeof data !== 'object') {
                throw new Error('Réponse invalide de l’API des unités.');
            }
            if (!response.ok) {
                throw new Error(
                    typeof data.error === 'string'
                        ? data.error
                        : 'Impossible de récupérer l’unité de cet ingrédient.'
                );
            }
            if (typeof data.unite !== 'string' || data.unite.trim() === '') {
                throw new Error('La réponse de l’API ne contient pas d’unité valide.');
            }

            unitLabel.textContent = `(${data.unite})`;
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            unitError.textContent = error instanceof Error
                ? error.message
                : 'Impossible de récupérer l’unité de cet ingrédient.';
            unitError.hidden = false;
        }
    };
    ingredientSelect.addEventListener('change', () => updateUnit());
    row.querySelector('[data-action="add"]').addEventListener('click', () => addIngredientRow());
    row.querySelector('[data-action="remove"]').addEventListener('click', () => {
        row.remove();
        if (ingredientList.children.length === 0) {
            addIngredientRow();
        }
    });
    ingredientList.append(row);
    if (ingredientSelect.value !== '') {
        updateUnit();
    }
}

for (const ingredient of initialIngredients) {
    addIngredientRow(ingredient);
}

if (ingredientList.children.length === 0) {
    addIngredientRow();
}
