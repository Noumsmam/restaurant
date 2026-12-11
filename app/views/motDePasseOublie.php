<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Mot de passe oublie | Resto</title>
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

        .reset-card {
            width: min(100%, 520px);
            overflow: hidden;
            background: var(--paper);
            border: 1px solid rgba(31, 41, 55, 0.08);
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        }

        .reset-panel {
            padding: 38px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--accent-dark);
            font-size: 0.84rem;
            font-weight: 650;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .reset-heading {
            margin-top: 28px;
        }

        .reset-heading p {
            margin: 0 0 8px;
            color: var(--accent);
            font-size: 0.72rem;
            font-weight: 750;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .reset-heading h1 {
            margin: 0;
            color: var(--ink);
            font-size: clamp(1.85rem, 5vw, 2.45rem);
            line-height: 1.08;
            letter-spacing: -0.04em;
        }

        .reset-description {
            margin: 14px 0 26px;
            color: var(--muted);
            font-size: 0.91rem;
            line-height: 1.55;
        }

        .form-message {
            margin: 0 0 18px;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .form-message-error {
            color: #922f25;
            background: #fff1ef;
            border: 1px solid #f2d0cb;
        }

        .form-message-success {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .form-message ul {
            margin: 0;
            padding-left: 18px;
        }

        .reset-form {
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

        .form-field input[aria-invalid="true"] {
            border-color: #dc2626;
        }

        .field-error {
            color: #b91c1c;
            font-size: 0.78rem;
            line-height: 1.35;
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

        .security-note {
            margin: 24px 0 0;
            padding-top: 18px;
            color: var(--muted);
            border-top: 1px solid var(--line);
            font-size: 0.82rem;
            line-height: 1.5;
            text-align: center;
        }

        @media (max-width: 680px) {
            body {
                min-height: 100vh;
                padding: 20px;
            }

            .reset-panel {
                padding: 30px 24px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 0;
                background: var(--paper);
            }

            .reset-card {
                min-height: 100vh;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .reset-panel {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>
    <main class="reset-card">
        <section class="reset-panel" aria-labelledby="reset-title">
            <a class="back-link" href="/login">
                <span aria-hidden="true">&larr;</span> Retour à la connexion
            </a>

            <header class="reset-heading">
                <p>Compte Resto</p>
                <h1 id="reset-title">Mot de passe oublié</h1>
            </header>

            <p class="reset-description">
                Saisissez l’adresse e-mail associée à votre compte. Vous pourrez ensuite
                réinitialiser votre mot de passe à partir du lien reçu.
            </p>

            <?php if (!empty($error)): ?>
                <div class="form-message form-message-error" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($message)): ?>
                <div class="form-message form-message-success" role="status">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="form-message form-message-error" role="alert">
                    <ul>
                        <?php foreach ($errors as $fieldErrors): ?>
                            <?php foreach ((array) $fieldErrors as $errorMessage): ?>
                                <li><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="reset-form" action="/mot-de-passe-oublie" method="post">
                <div class="form-field">
                    <label for="email">Adresse e-mail</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="vous@exemple.com"
                        value="<?= htmlspecialchars($values['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        aria-invalid="<?= !empty($errors['email']) ? 'true' : 'false' ?>"
                        <?= !empty($errors['email']) ? 'aria-describedby="email-error"' : '' ?>
                        required
                    >
                    <?php if (!empty($errors['email'])): ?>
                        <span class="field-error" id="email-error" role="alert">
                            <?= htmlspecialchars(implode(' ', $errors['email']), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    <?php endif; ?>
                </div>

                <button class="submit-button" type="submit">
                    Envoyer le lien <span aria-hidden="true">&rarr;</span>
                </button>
            </form>

            <p class="security-note">
                Pour des raisons de sécurité, nous utilisons le même message
                que le compte existe ou non.
            </p>
        </section>
    </main>
</body>
</html>
