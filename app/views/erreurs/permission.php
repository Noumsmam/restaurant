<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Accès refusé | Resto</title>
    <link rel="stylesheet" href="/css/commande.css">
    <style>
        .permission-error {
            max-width: 640px;
            margin: min(12vh, 120px) auto;
            padding: 48px 28px;
            text-align: center;
        }

        .error-code {
            margin-bottom: 12px;
            color: #b45309;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.14em;
        }

        .permission-error h1 {
            margin-bottom: 12px;
        }

        .permission-error p:not(.error-code) {
            margin-bottom: 24px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="panel permission-error" aria-labelledby="permission-error-title">
            <p class="error-code">ERREUR 403</p>
            <h1 id="permission-error-title">Accès refusé</h1>
            <p>Vous n’avez pas les permissions nécessaires pour faire cette action.</p>
            <a class="button-link" href="/home">Retour à l’accueil</a>
        </section>
    </main>
</body>
</html>
