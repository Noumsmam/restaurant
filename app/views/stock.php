<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/dashboard">← Retour au tableau de bord</a>
                <h1>Stock</h1>
                <p>Consultez les quantités d’ingrédients disponibles.</p>
            </div>
        </header>

        <section class="panel" aria-labelledby="stock-title">
            <div class="section-heading">
                <div>
                    <h2 id="stock-title">Ingrédients en stock</h2>
                    <p>Exemple de stock — ces données sont statiques.</p>
                </div>
                <a class="button-link" href="/stock/charger">Charger le stock</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Ingrédients</th>
                            <th scope="col">Quantité</th>
                            <th scope="col">Unité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stocks as $stock): ?>
                            <tr>
                                <th scope="row"><?= htmlspecialchars($stock['libelle']) ?></th>
                                <td><?= htmlspecialchars($stock['total_quantite']) ?></td>
                                <td><?= htmlspecialchars($stock['unite']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
