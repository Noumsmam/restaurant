# Resto

Application web de gestion d'un restaurant : menu, plats, commandes, comptes et
tableau de bord.

## Prérequis

- PHP 7.4 ou supérieur
- Composer
- Extensions PHP `PDO`, `pdo_sqlite` et `json`

## Installation

Depuis la racine du dépôt :

```bash
composer install
```

Le projet utilise SQLite. La configuration se trouve dans
`app/config/config.php` et pointe par défaut vers `app/resto.db`. Si ce fichier
de configuration n'existe pas dans votre copie, créez-le à partir du modèle :

```bash
cp app/config/config_sample.php app/config/config.php
```

## Préparer la base de données

Pour créer la base depuis le schéma `base/Base.sql` et ajouter les données de
démonstration :

```bash
php seed.php --reset --seed
```

**Attention :** `--reset` supprime les tables et les données actuelles avant de
recréer la base. N'utilisez pas cette commande si vous souhaitez conserver des
données.

<<<<<<< HEAD
Si la base est déjà initialisée et que vous voulez seulement ajouter les données
de démonstration :

```bash
php seed.php
```

Cette commande n'exécute pas `Base.sql`. Le script ajoute les données de test
une seule fois.

Au démarrage, l'application ajoute automatiquement la colonne `description` à
une ancienne table `plats` qui ne la contient pas encore, sans supprimer les
données existantes.

## Lancer l'application

```bash
composer start
```

Ouvrez ensuite [http://localhost:8000](http://localhost:8000) dans votre
navigateur. Pour arrêter le serveur PHP, utilisez `Ctrl+C` dans le terminal.

Vous pouvez aussi démarrer le serveur directement avec PHP :

```bash
php -S localhost:8000 -t public
```

## Comptes de démonstration

| Rôle | Adresse e-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@example.com` | `password` |
| Employé de démonstration | `demo.employe@resto.local` | `password` |

Le compte employé est ajouté par `php seed.php` ou par `php seed.php --reset
--seed`.

## Réinitialisation du mot de passe

L'envoi du lien de réinitialisation est simulé : le lien est écrit dans
`storage/password-reset.log` au lieu d'être envoyé par e-mail. Cette méthode est
destinée au développement et aux tests, pas à la production.
=======
Lors du démarrage, l'application ajoute automatiquement, sans supprimer les données,
les colonnes manquantes `description` et `delete_at` à la table `plats`, ainsi que
`delete_at` à la table `commande`. Les suppressions de plats et de commandes sont
réversibles depuis la corbeille accessible aux administrateurs.
>>>>>>> nomena
