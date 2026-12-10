# RESTAURANT 

### Liste des demandes
- gestion commande
- Gesttion caisse (payement commande d une table)
- Facturation
- Gestion stock restaurant (input / output)
- Gestion Reservation
- Dashboard (KPI/benef-perte-CA)

### Techno 
- php Flight
- js 
- SQLITE (BD)

## Initialiser la base et les données de test

Depuis la racine du projet, ajoutez les données de démonstration avec :

```bash
php seed.php
```

Cette commande ajoute un compte employé et trois commandes de test à des dates
différentes après aujourd'hui. Elle ne les ajoute qu'une seule fois. Identifiants
du compte de test : `demo.employe@resto.local` avec le mot de passe `password`.

Pour restaurer la base à son état initial défini dans `base/Base.sql` (cette
opération supprime les données présentes), exécutez :

```bash
php seed.php --reset
```

Pour restaurer la base puis y ajouter les données de démonstration :

```bash
php seed.php --reset --seed
```

Le compte administrateur initial est `admin@example.com`, avec le mot de passe
`password`.

Lors du démarrage, l'application ajoute automatiquement la colonne `description`
à une table `plats` déjà existante, sans supprimer les données.