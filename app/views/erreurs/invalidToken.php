<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Lien invalide | Resto</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #1f2937;
            --muted: #64748b;
            --accent: #0f766e;
            --accent-dark: #115e59;
            --line: #dbe3ea;
            --paper: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 32px 20px;
            color: var(--ink);
            background: #f5f7fa;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .error-card {
            width: min(100%, 520px);
            padding: 38px;
            text-align: center;
            background: var(--paper);
            border: 1px solid rgba(31, 41, 55, 0.08);
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        }

        .error-code {
            width: 64px;
            height: 64px;
            margin: 0 auto 20px;
            display: grid;
            place-items: center;
            color: #b91c1c;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 50%;
            font-size: 1.6rem;
            font-weight: 750;
        }

        .error-card h1 {
            margin: 0;
            font-size: clamp(1.75rem, 5vw, 2.25rem);
            letter-spacing: -0.04em;
        }

        .error-card p {
            margin: 14px 0 26px;
            color: var(--muted);
            line-height: 1.55;
        }

        .error-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .action-link {
            min-height: 48px;
            padding: 0 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fffaf3;
            background: var(--accent);
            border-radius: 9px;
            font-size: 0.88rem;
            font-weight: 650;
            text-decoration: none;
        }

        .action-link:hover {
            background: var(--accent-dark);
        }

        .action-link.secondary {
            color: var(--accent-dark);
            background: #fff;
            border: 1px solid var(--line);
        }

        .action-link.secondary:hover {
            background: #f8fafc;
        }

        @media (max-width: 400px) {
            body {
                padding: 0;
                background: var(--paper);
            }

            .error-card {
                min-height: 100vh;
                padding: 24px 20px;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <main class="error-card" role="alert" aria-labelledby="invalid-token-title">
        <div class="error-code" aria-hidden="true">!</div>
        <h1 id="invalid-token-title">Lien invalide ou expiré</h1>
        <p>
            Ce lien de réinitialisation n’est plus utilisable. Il peut avoir expiré,
            avoir déjà été utilisé ou ne plus exister.
        </p>
        <div class="error-actions">
            <a class="action-link" href="/mot-de-passe-oublie">Nouvelle demande</a>
            <a class="action-link secondary" href="/login">Retour à la connexion</a>
        </div>
    </main>
</body>
</html>
