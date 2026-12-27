const ingredientSelect = document.getElementById('ingredient');
const quantiteLabel = document.getElementById('quantite-label');
const ingredientError = document.getElementById('ingredient-error');

let uniteRequest;

ingredientSelect.addEventListener('change', async () => {
    uniteRequest?.abort();
    quantiteLabel.textContent = 'Quantité';
    ingredientError.hidden = true;
    ingredientError.textContent = '';

    if (ingredientSelect.value === '') {
        return;
    }

    uniteRequest = new AbortController();

    try {
        const response = await fetch(
            `/api/ingredients/${encodeURIComponent(ingredientSelect.value)}/unite`,
            {
                headers: { Accept: 'application/json' },
                signal: uniteRequest.signal,
            }
        );
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Impossible de récupérer l’unité de cet ingrédient.');
        }

        quantiteLabel.textContent = `Quantité (${data.unite})`;
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        ingredientError.textContent = error instanceof Error
            ? error.message
            : 'Impossible de récupérer l’unité de cet ingrédient.';
        ingredientError.hidden = false;
    }
});

if (ingredientSelect.value !== '') {
    ingredientSelect.dispatchEvent(new Event('change'));
}
