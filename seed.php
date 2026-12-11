<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function showUsage(): void
{
    echo "Usage : php seed.php [--seed] [--reset] [--help]\n";
    echo "  --seed   Ajoute les données de test (option par défaut).\n";
    echo "  --reset  Restaure la base à partir de base/Base.sql.\n";
    echo "  --reset --seed  Restaure la base puis ajoute les données de test.\n";
}

function assertApplicationSchema(PDO $pdo): void
{
    $requiredTables = [
        'role',
        'utilisateur',
        'categorie',
        'plats',
        'resto_table',
        'status_commande',
        'commande',
        'ligne_commande',
    ];
    $existingTables = $pdo->query(
        "SELECT name FROM sqlite_master WHERE type = 'table'"
    )->fetchAll(PDO::FETCH_COLUMN);
    $missingTables = array_diff($requiredTables, $existingTables);

    if ($missingTables !== []) {
        throw new RuntimeException(
            'Le schéma de la base est incomplet. Lancez `php seed.php --reset` pour le restaurer.'
        );
    }
}

function resetDatabase(PDO $pdo, string $schemaPath): void
{
    if (!is_file($schemaPath)) {
        throw new RuntimeException('Fichier de schéma introuvable : ' . $schemaPath);
    }

    $schema = file_get_contents($schemaPath);
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire le fichier de schéma : ' . $schemaPath);
    }

    $tablesToDrop = [
        'histo_changement_commande',
        'password_reset',
        'ligne_commande',
        'commande',
        'plats',
        'categorie',
        'utilisateur',
        'resto_table',
        'status_commande',
        'role',
    ];

    $pdo->exec('PRAGMA foreign_keys = OFF');

    try {
        $pdo->beginTransaction();

        foreach ($tablesToDrop as $table) {
            $pdo->exec('DROP TABLE IF EXISTS "' . $table . '"');
        }

        $pdo->exec($schema);

        $violations = $pdo->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_ASSOC);
        if ($violations !== []) {
            throw new RuntimeException('La base restaurée contient des références invalides.');
        }

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    } finally {
        $pdo->exec('PRAGMA foreign_keys = ON');
    }
}

function getIdByLabel(PDO $pdo, string $table, string $label): int
{
    $allowedTables = ['role', 'resto_table', 'status_commande'];
    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException('Table de recherche non autorisée.');
    }

    $statement = $pdo->prepare('SELECT id FROM ' . $table . ' WHERE libelle = :label LIMIT 1');
    $statement->execute(['label' => $label]);
    $id = $statement->fetchColumn();

    if ($id === false) {
        throw new RuntimeException('Valeur introuvable dans ' . $table . ' : ' . $label);
    }

    return (int) $id;
}

function ensureStatus(PDO $pdo, string $label): int
{
    $statement = $pdo->prepare('SELECT id FROM status_commande WHERE libelle = :label LIMIT 1');
    $statement->execute(['label' => $label]);
    $id = $statement->fetchColumn();

    if ($id !== false) {
        return (int) $id;
    }

    $insert = $pdo->prepare('INSERT INTO status_commande (libelle) VALUES (:label)');
    $insert->execute(['label' => $label]);

    return (int) $pdo->lastInsertId();
}

function getProduct(PDO $pdo, string $label): array
{
    $statement = $pdo->prepare('SELECT id, prix FROM plats WHERE libelle = :label LIMIT 1');
    $statement->execute(['label' => $label]);
    $product = $statement->fetch(PDO::FETCH_ASSOC);

    if ($product === false) {
        throw new RuntimeException('Plat nécessaire aux données de test introuvable : ' . $label);
    }

    return [
        'id' => (int) $product['id'],
        'prix' => (float) $product['prix'],
    ];
}

function seedTestData(PDO $pdo): bool
{
    $demoEmail = 'demo.employe@resto.local';
    $existingDemoUser = $pdo->prepare('SELECT id FROM utilisateur WHERE email = :email LIMIT 1');
    $existingDemoUser->execute(['email' => $demoEmail]);

    if ($existingDemoUser->fetchColumn() !== false) {
        return false;
    }

    $pdo->beginTransaction();

    try {
        $employeeRoleId = getIdByLabel($pdo, 'role', 'Employé');
        $insertUser = $pdo->prepare(
            'INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role)
             VALUES (:nom, :prenom, :email, :password, :role)'
        );
        $insertUser->execute([
            'nom' => 'Démo',
            'prenom' => 'Employé',
            'email' => $demoEmail,
            'password' => password_hash('password', PASSWORD_DEFAULT),
            'role' => $employeeRoleId,
        ]);

        $statusIds = [
            'En attente' => ensureStatus($pdo, 'En attente'),
            'Payée' => ensureStatus($pdo, 'Payée'),
        ];

        $products = [
            'Jus Le Fruit au verre' => getProduct($pdo, 'Jus Le Fruit au verre'),
            'Nuggets de poulet' => getProduct($pdo, 'Nuggets de poulet'),
            'Eau Vive 50cl' => getProduct($pdo, 'Eau Vive 50cl'),
            'Porc caramélisé' => getProduct($pdo, 'Porc caramélisé'),
            'Cristalline 1L' => getProduct($pdo, 'Cristalline 1L'),
            'Bol renversé mixte' => getProduct($pdo, 'Bol renversé mixte'),
        ];

        $today = new DateTimeImmutable(
            (string) $pdo->query("SELECT date('now', 'localtime')")->fetchColumn()
        );
        $orders = [
            [
                'table' => 'Table 1',
                'days_ahead' => 1,
                'time' => '09:15:00',
                'status' => 'En attente',
                'items' => [
                    ['Nuggets de poulet', 2],
                    ['Jus Le Fruit au verre', 1],
                ],
            ],
            [
                'table' => 'Table 2',
                'days_ahead' => 2,
                'time' => '10:30:00',
                'status' => 'Payée',
                'items' => [
                    ['Porc caramélisé', 1],
                    ['Eau Vive 50cl', 2],
                ],
            ],
            [
                'table' => 'Table 3',
                'days_ahead' => 3,
                'time' => '11:45:00',
                'status' => 'En attente',
                'items' => [
                    ['Bol renversé mixte', 1],
                    ['Cristalline 1L', 1],
                ],
            ],
        ];

        $existingOrder = $pdo->prepare(
            'SELECT id FROM commande WHERE id_table = :table AND date_commande = :date LIMIT 1'
        );
        $insertOrder = $pdo->prepare(
            'INSERT INTO commande (id_table, id_status, date_commande)
             VALUES (:table, :status, :date)'
        );
        $insertLine = $pdo->prepare(
            'INSERT INTO ligne_commande (id_commande, id_plat, quantite, prix_unitaire)
             VALUES (:order, :product, :quantity, :price)'
        );

        foreach ($orders as $order) {
            $tableId = getIdByLabel($pdo, 'resto_table', $order['table']);
            $date = $today->modify('+' . $order['days_ahead'] . ' days')->format('Y-m-d')
                . ' ' . $order['time'];

            $existingOrder->execute(['table' => $tableId, 'date' => $date]);
            if ($existingOrder->fetchColumn() !== false) {
                continue;
            }

            $insertOrder->execute([
                'table' => $tableId,
                'status' => $statusIds[$order['status']],
                'date' => $date,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            foreach ($order['items'] as [$productLabel, $quantity]) {
                $product = $products[$productLabel];
                $insertLine->execute([
                    'order' => $orderId,
                    'product' => $product['id'],
                    'quantity' => $quantity,
                    'price' => $product['prix'],
                ]);
            }
        }

        $pdo->commit();
        return true;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

try {
    $arguments = array_slice($argv, 1);
    if (in_array('--help', $arguments, true)) {
        showUsage();
        exit(0);
    }

    $unknownArguments = array_diff($arguments, ['--seed', '--reset']);
    if ($unknownArguments !== []) {
        showUsage();
        throw new InvalidArgumentException('Option inconnue : ' . reset($unknownArguments));
    }

    $reset = in_array('--reset', $arguments, true);
    $seed = !$reset || in_array('--seed', $arguments, true);

    $autoloadPath = __DIR__ . '/vendor/autoload.php';
    $configPath = __DIR__ . '/app/config/config.php';
    if (!is_file($autoloadPath) || !is_file($configPath)) {
        throw new RuntimeException('Dépendances ou configuration introuvables. Vérifiez Composer et app/config/config.php.');
    }

    require $autoloadPath;
    $ds = DIRECTORY_SEPARATOR;
    $app = Flight::app();
    $config = require $configPath;
    $databasePath = $config['database']['file_path'] ?? null;

    if (!is_string($databasePath) || $databasePath === '') {
        throw new RuntimeException('Le chemin SQLite est absent de la configuration.');
    }

    $pdo = new PDO('sqlite:' . $databasePath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');

    if ($reset) {
        resetDatabase($pdo, __DIR__ . '/base/Base.sql');
        echo "Base réinitialisée à partir de base/Base.sql.\n";
        echo "Compte administrateur : admin@example.com / password\n";
    }

    if ($seed) {
        assertApplicationSchema($pdo);

        if (seedTestData($pdo)) {
            echo "Données de test ajoutées : 3 commandes à des dates futures et un compte employé.\n";
            echo "Compte de test : demo.employe@resto.local / password\n";
        } else {
            echo "Les données de test sont déjà présentes ; aucun doublon ajouté.\n";
        }
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Erreur : ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
