<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Connexion | Resto</title>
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

        .login-card {
            width: min(100%, 900px);
            min-height: 540px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            overflow: hidden;
            background: var(--paper);
            border: 1px solid rgba(31, 41, 55, 0.08);
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        }

        .welcome-panel {
            position: relative;
            isolation: isolate;
            display: flex;
            flex-direction: column;
            padding: 38px;
            overflow: hidden;
            color: #fffaf3;
            background:
                radial-gradient(ellipse at 70% 72%, rgba(153, 246, 228, 0.2), transparent 40%),
                linear-gradient(145deg, #134e4a, #0f766e 55%, #0d9488);
        }

        .brand {
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
            color: inherit;
            font-family: inherit;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.06em;
            text-decoration: none;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 250, 243, 0.56);
            border-radius: 50%;
            font-size: 1.1rem;
        }

        .brand-dot {
            color: #99f6e4;
        }

        .welcome-copy {
            z-index: 1;
            max-width: 320px;
            margin: auto 0;
        }

        .welcome-copy p {
            margin: 0 0 14px;
            color: #99f6e4;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        .welcome-copy h1 {
            margin: 0;
            font-family: inherit;
            font-size: clamp(2.4rem, 4vw, 3.25rem);
            font-weight: 500;
            letter-spacing: -0.045em;
            line-height: 1.08;
        }

        .welcome-copy .welcome-description {
            max-width: 290px;
            margin: 18px 0 0;
            color: rgba(255, 250, 243, 0.76);
            font-size: 0.95rem;
            font-weight: 400;
            letter-spacing: 0;
            line-height: 1.7;
            text-transform: none;
        }

        .plate-art {
            position: absolute;
            right: -58px;
            bottom: 36px;
            width: 220px;
            aspect-ratio: 1;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            box-shadow: 0 0 0 12px rgba(255, 255, 255, 0.035);
        }

        .plate-art::before,
        .plate-art::after {
            position: absolute;
            content: "";
            border-radius: 50%;
        }

        .plate-art::before {
            inset: 24px;
            border: 1px solid rgba(255, 255, 255, 0.32);
        }

        .plate-art::after {
            inset: 48px;
            background: radial-gradient(circle at 38% 36%, #99f6e4, #14b8a6 68%, #0f766e);
            box-shadow: inset 0 0 18px rgba(15, 23, 42, 0.2);
        }

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 56px clamp(30px, 6vw, 68px);
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .form-heading p {
            margin: 0 0 11px;
            color: var(--accent);
            font-size: 0.72rem;
            font-weight: 750;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        .form-heading h2 {
            margin: 0;
            font-family: inherit;
            font-size: clamp(2rem, 3.5vw, 2.6rem);
            font-weight: 500;
            letter-spacing: -0.04em;
        }

        .form-heading .form-description {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 0.91rem;
            line-height: 1.5;
            letter-spacing: 0;
            text-transform: none;
        }

        .form-message {
            margin: 0 0 18px;
            padding: 12px 14px;
            color: #922f25;
            background: #fff1ef;
            border: 1px solid #f2d0cb;
            border-radius: 8px;
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .login-form {
            display: grid;
            gap: 20px;
        }

        .form-field {
            display: grid;
            gap: 8px;
        }

        .form-field label {
            color: #334155;
            font-size: 0.82rem;
            font-weight: 650;
        }

        .form-field input {
            width: 100%;
            min-height: 51px;
            padding: 0 14px;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 9px;
            outline: none;
            font: inherit;
            font-size: 0.88rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .form-field input::placeholder {
            color: #94a3b8;
        }

        .form-field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
        }

        .submit-button {
            min-height: 53px;
            margin-top: 5px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fffaf3;
            background: var(--accent);
            border: 0;
            border-radius: 9px;
            cursor: pointer;
            font: inherit;
            font-size: 0.92rem;
            font-weight: 650;
            transition: background 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
        }

        .submit-button:hover {
            background: var(--accent-dark);
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.2);
            transform: translateY(-1px);
        }

        .submit-button:focus-visible {
            outline: 3px solid rgba(15, 118, 110, 0.3);
            outline-offset: 3px;
        }

        .signup-link {
            margin: 24px 0 0;
            color: var(--muted);
            font-size: 0.84rem;
            text-align: center;
        }

        .signup-link a {
            margin-left: 4px;
            color: var(--accent-dark);
            font-weight: 650;
            text-decoration: none;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 680px) {
            body {
                padding: 20px;
            }

            .login-card {
                max-width: 500px;
                grid-template-columns: 1fr;
            }

            .welcome-panel {
                min-height: 250px;
                padding: 26px;
            }

            .welcome-copy {
                margin: 38px 0 0;
            }

            .welcome-copy h1 {
                max-width: 290px;
                font-size: 2rem;
            }

            .welcome-copy .welcome-description {
                max-width: 280px;
                margin-top: 10px;
                font-size: 0.87rem;
            }

            .plate-art {
                right: -100px;
                bottom: -96px;
                width: 200px;
                opacity: 0.55;
            }

            .form-panel {
                padding: 34px 26px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 0;
                background: var(--paper);
            }

            .login-card {
                min-height: 100vh;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .welcome-panel {
                min-height: 235px;
            }

            .form-panel {
                padding: 28px 24px;
            }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <section class="welcome-panel" aria-label="Bienvenue chez Resto">
            <a class="brand" href="/" aria-label="Resto, accueil">
                <span class="brand-mark" aria-hidden="true">R</span>
                <span>resto<span class="brand-dot">.</span></span>
            </a>

            <div class="welcome-copy">
                <p>Ravi de vous revoir</p>
                <h1>Votre table vous attend.</h1>
                <p class="welcome-description">Connectez-vous pour retrouver votre espace et continuer votre expérience chez Resto.</p>
            </div>

            <div class="plate-art" aria-hidden="true"></div>
        </section>

        <section class="form-panel" aria-labelledby="login-title">
            <header class="form-heading">
                <p>Votre espace</p>
                <h2 id="login-title">Connexion</h2>
                <p class="form-description">Entrez vos identifiants pour accéder à votre compte.</p>
            </header>

            <?php if (!empty($error)): ?>
                <div class="form-message" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="form-message" role="alert">
                    <ul>
                        <?php foreach ($errors as $fieldErrors): ?>
                            <?php foreach ($fieldErrors as $errorMessage): ?>
                                <li><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="login-form" action="/login" method="post">
                <div class="form-field">
                    <label for="email">Adresse e-mail</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="vous@exemple.com"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input
                        id="mot_de_passe"
                        name="mot_de_passe"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Votre mot de passe"
                        required
                    >
                </div>

                <button class="submit-button" type="submit">
                    Se connecter <span aria-hidden="true">&rarr;</span>
                </button>
            </form>

            <p class="signup-link">
                Vous n’avez pas encore de compte ?
                <a href="/inscription">Créer un compte</a>
            </p>
        </section>
    </main>
</body>
</html>
