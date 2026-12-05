<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Page introuvable | Resto</title>
    <link rel="stylesheet" href="/css/commande.css">
    <style>
        .not-found {
            max-width: 640px;
            margin: min(12vh, 120px) auto;
            padding: 48px 28px;
            text-align: center;
        }

        .error-code {
            margin-bottom: 12px;
            color: #0f766e;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.14em;
        }

        .not-found h1 {
            margin-bottom: 12px;
        }

        .not-found p:not(.error-code) {
            margin-bottom: 24px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="panel not-found" aria-labelledby="not-found-title">
            <p class="error-code">ERREUR 404</p>
            <h1 id="not-found-title">Page introuvable</h1>
            <p>La page demandée n’existe pas ou a été déplacée.</p>
            <a class="button-link" href="/home">Retour à l’accueil</a>
        </section>
    </main>
</body>
</html>
