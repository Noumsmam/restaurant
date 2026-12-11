# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | RL222-star |
| ETU 1 (numéro étudiant du membre 1) | ETU003904 |
| Membre 2 (user git) | Noumsmam |
| ETU 2 (numéro étudiant du membre 2) | ETU004015 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | resto |
| Adresse du dépôt Git | https://github.com/Noumsmam/restaurant/ |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [ x ] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [ x ] Tri, recherche et filtres fonctionnent côté serveur
- [ x ] La suppression logique (`deleted_at`) fonctionne
- [ x ] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [ x ] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Termine | 7 dec |
| 2 | Vérification de l'adresse e-mail | A faire |  |
| 3 | Journal des actions sensibles | Termine | 11 dec |
| 4 | Historique des changements de statut des commandes | Terminer | 11 dec |
| 5 | Tests de sécurité de la partie 1 | Termine | 7 dec |
| 6 | Jalon de la partie 1 | Termine | 7 dec |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [ x ] | 7 dec | ETU003904 |
| Jeton aléatoire stocké avec une date d'expiration | [ ] | … | … |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [ ] | … | … |
| Page de saisie du nouveau mot de passe | [ x ] | 7 dec | ETU003904 |
| Jeton à usage unique, invalidé après emploi | [ ] | … | … |
| Message identique que le compte existe ou non | [ ] | … | … |
| Limite du nombre de demandes par adresse ou par période | [ ] | … | … |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : …
- Jeton stocké en clair ou haché, avec la raison : …
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : …

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

…

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [ ] | … | … |
| Lien de vérification envoyé à l'inscription | [ ] | … | … |
| Renvoi possible du lien | [ ] | … | … |
| Accès limité tant que l'adresse n'est pas vérifiée | [ ] | … | … |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [ ] | … | … |
| Ancienne adresse conservée jusqu'à la confirmation | [ ] | … | … |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

…

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [ x ] | 11 dec | ETU004015 |
| Connexions échouées enregistrées | [ ] | … | … |
| Suppressions (logiques et définitives) enregistrées | [ x ] | 11 dec | ETU004015 |
| Changements de rôle enregistrés | [ ] | … | … |
| Écran `/admin/journal` réservé à l'administrateur | [ x ] | 11 dec | ETU004015 |
| Liste paginée avec filtre par action, utilisateur et date | [ ] | … | … |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [ x ] | 11 dec | ETU004015 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| suppression | il est important de voir qui supprime et touche a la base |
| connexion | suivie des connexion des utilisateur |


---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [ x ] | 11 dec | ETU004015 |
| Enregistrement automatique à chaque changement de statut | [ x ] | 11 dec | ETU004015 |
| Affichage chronologique dans le détail d'une commande | [ ] | … | … |
| Transitions de statut autorisées définies et contrôlées côté serveur | [ x ] | 7 dec | ETU004015 |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| en attente | paye | admin et employe |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | … |
| Jeton de réinitialisation déjà utilisé | Refusé | … |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | … |
| Plusieurs demandes rapprochées | Limite appliquée | … |
| Accès au journal avec un compte non administrateur | Refus (403) | acces refuse |
| Changement de statut non autorisé par un utilisateur | Refus | erreur de permission |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [ x ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ x ] `schema.sql` et `seed.sql` à jour
- [ x ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| generation de code/ explication | copilote | comment ajouter ces tables sans drop le base | pas de doublon de table | service.php |
|idee de conception|claude|donne moi un exemple de table pour un historique d action|---|---|


**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11 dec | 2h30 | historique | … | … |
| 11 dec | 3h10 | token | … | gestion de la duree et des doublons |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | authentification/backoffice utilisateur et role  |
| Membre 2 (ETU 2) | affichage/backoffice commande/ pagination |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** la gestion de token

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** gestion de token

**Points à reprendre avec l'enseignant :** gestion de token + journal audit
