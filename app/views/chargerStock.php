<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$errors = $errors ?? [];
$values = $values ?? [];
$fieldError = static fn(string $field): string => implode(' ', $errors[$field] ?? []);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charger le stock | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/stock">← Retour au stock</a>
                <h1>Charger le stock</h1>
                <p>Renseignez les informations de l’approvisionnement.</p>
            </div>
        </header>

        <form action="/stock/store" method="post">
            <section class="panel" aria-label="Informations de l’approvisionnement">
                <div class="field">
                    <label for="ingredient">Ingrédient</label>
                    <select
                        id="ingredient"
                        name="id_ingredient"
                        aria-invalid="<?= isset($errors['id_ingredient']) ? 'true' : 'false' ?>"
                        <?= isset($errors['id_ingredient']) ? 'aria-describedby="id-ingredient-error"' : '' ?>
                        required
                    >
                        <option value="">Choisir un ingrédient</option>
                        <?php foreach ($ingredients as $ingredient): ?>
                            <option
                                value="<?= $escape($ingredient['id']) ?>"
                                <?= (string) ($values['id_ingredient'] ?? '') === (string) $ingredient['id'] ? 'selected' : '' ?>
                            >
                                <?= $escape($ingredient['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['id_ingredient'])): ?>
                        <span class="field-error" id="id-ingredient-error" role="alert">
                            <?= $escape($fieldError('id_ingredient')) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label id="quantite-label" for="quantite">Quantité</label>
                    <input
                        type="number"
                        id="quantite"
                        name="quantite"
                        min="0.01"
                        step="0.01"
                        value="<?= $escape($values['quantite'] ?? '') ?>"
                        aria-invalid="<?= isset($errors['quantite']) ? 'true' : 'false' ?>"
                        <?= isset($errors['quantite']) ? 'aria-describedby="quantite-error"' : '' ?>
                        required
                    >
                    <?php if (isset($errors['quantite'])): ?>
                        <span class="field-error" id="quantite-error" role="alert">
                            <?= $escape($fieldError('quantite')) ?>
                        </span>
                    <?php endif; ?>
                    <p id="ingredient-error" class="notice error" role="alert" hidden></p>
                </div>

                <div class="field">
                    <label for="date">Date</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="<?= $escape($values['date'] ?? date('Y-m-d')) ?>"
                        aria-invalid="<?= isset($errors['date']) ? 'true' : 'false' ?>"
                        <?= isset($errors['date']) ? 'aria-describedby="date-error"' : '' ?>
                        required
                    >
                    <?php if (isset($errors['date'])): ?>
                        <span class="field-error" id="date-error" role="alert">
                            <?= $escape($fieldError('date')) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="montant">Montant (Ar)</label>
                    <input
                        type="number"
                        id="montant"
                        name="montant"
                        min="0"
                        step="1"
                        value="<?= $escape($values['montant'] ?? '') ?>"
                        aria-invalid="<?= isset($errors['montant']) ? 'true' : 'false' ?>"
                        <?= isset($errors['montant']) ? 'aria-describedby="montant-error"' : '' ?>
                        required
                    >
                    <?php if (isset($errors['montant'])): ?>
                        <span class="field-error" id="montant-error" role="alert">
                            <?= $escape($fieldError('montant')) ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div class="field">
                    <button type="submit">Enregistrer</button>
                </div>
            </section>
        </form>
    </main>
    <script src="/js/charger-stock.js" defer></script>
</body>
</html>
