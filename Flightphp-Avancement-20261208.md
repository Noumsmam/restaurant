# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Noumsmam |
| ETU 1 (numéro étudiant du membre 1) | ETU004015 |
| Membre 2 (user git) | RL222-star |
| ETU 2 (numéro étudiant du membre 2) | ETU003904 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | resto |
| Adresse du dépôt Git | https://github.com/Noumsmam/restaurant |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [ x ] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [ x ] Les rôles et la protection des routes fonctionnent
- [ x ] Les clients : liste, détail, création, modification et suppression avec confirmation
- [ x ] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [ ] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** Creation du README contenant le lancement du projet
---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | À faire | … |
| 2 | Commandes et lignes de commande | À faire | … |
| 3 | Tri, recherche et filtres | À faire | … |
| 4 | Formulaires complets | À faire | … |
| 5 | Suppression logique et suppression définitive | À faire | … |
| 6 | Tableau de bord | À faire | … |
| 7 | Profil et paramètres | À faire | … |
| 8 | Navigation et retours à l'utilisateur | À faire | … |
| 9 | Design finalisé | À faire | … |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [ x ] | 5 dec | ETU004015 |
| Liste des produits avec leur catégorie | [ x ] | 5 dec | ETU004015 |
| Détail d'un produit | [ x ] | 9 dec | ETU003904 |
| Création et modification d'un produit (prix, stock, catégorie) | [ x ] | 5 dec | ETU003904 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [ X ] | 5 dec | ETU003904 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

…

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [ x ] | 5 dec | ETU004015 |
| Création d'une commande avec plusieurs lignes | [ x ] | 5 dec | ETU004015  |
| Prix unitaire copié dans la ligne (`unit_price`) | [ x ] | 5 dec | ETU004015 |
| Total de la commande recalculé à chaque modification des lignes | [ x ] | 5 dec | ETU004015 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ x ] | 7 dec | ETU004015 |
| Liste et détail d'une commande avec le client et les lignes | [ x ] | 5 dec | ETU003904 |
| Un utilisateur ne modifie que ses propres commandes | [ ] | … | … |
| Annulation d'une commande par le gestionnaire | [ ] | … | … |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

…

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [ x ] | 7 dec | ETU004015 |
| Recherche textuelle avec délai de déclenchement | [ x ] | 5 dec | ETU004015 |
| Filtres (statut, date, catégorie) | [ x ] | 5 dec | ETU004015 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [ ] | … | … |
| Message clair quand aucun résultat ne correspond | [ x ] | 5 dec | ETU004015 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [ x ] Message d'erreur affiché près du champ concerné
- [ x ] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [ x ] Validation côté serveur au moins aussi stricte que côté client
- [ x ] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | Tous les champs sont obligatoires ; nom et prénom de 2 à 100 caractères ; e-mail valide et unique ; mot de passe d'au moins 8 caractères | Erreurs de validation près du champ concerné ; si l'e-mail existe déjà : « Un utilisateur avec cet email existe déjà. » |
| Connexion | L'adresse e-mail et le mot de passe sont obligatoires ; l'adresse doit être valide | Messages de validation dans une alerte générale ; si les identifiants sont incorrects : « Email ou mot de passe incorrect. » |
| Création d'un plat | Libellé, catégorie et prix obligatoires ; catégorie entière et prix numérique côté serveur ; le formulaire impose aussi un prix supérieur ou égal à 0 | « Veuillez remplir correctement le formulaire. » dans un message général  |
| Création d'une commande | Table obligatoire, entière et existante ; au moins un plat ; quantités entières positives ou nulles ; plats sélectionnés existants | Message général : « Valeur invalide pour la table. », « Veuillez choisir une table valide. », « Veuillez ajouter au moins un plat à la commande. », ou message indiquant une quantité ou un plat invalide |
| Modification d'une commande | Même règles que la création : table existante, au moins un plat, quantités entières positives ou nulles et plats existants | Message général sous le titre : indication de la table, des quantités, du plat ou de la sélection invalide |
| Modification du profil | Nom, prénom et e-mail obligatoires ; nom et prénom de 2 à 100 caractères ; e-mail valide et non déjà utilisé | Erreurs dans un message général ; en cas d'e-mail déjà utilisé : « Un utilisateur avec cet email existe déjà. » |
| Changement de mot de passe | Ancien, nouveau et confirmation obligatoires ; nouveau mot de passe d'au moins 8 caractères ; confirmation identique ; ancien mot de passe correct | Erreurs dans un message général ; si l'ancien mot de passe est incorrect : « Il faut saisir le mot de passe actuel correct pour faire la modification. » |
| Paiement d'une commande | Identifiant de commande entier positif ; le paiement n'est accepté que si la commande est en attente | Succès : « La commande a été marquée comme payée. » ; erreur : « Cette commande n’existe pas ou n’est plus en attente. » |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ x ] | 7 dec | ETU004015 |
| Chiffre d'affaires | [ x ] | 7 dec | ETU004015 |
| Commandes en attente | [ x ] | 7 dec | ETU004015 |
| Choix de la période | [ ] | … | … |
| Graphique d'évolution adapté à la donnée | [ ] | … | … |
| Totaux identiques à ceux des listes | [ x ] | 7 dec | ETU004015 |

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT COUNT(DISTINCT commande.id) AS nombre_commandes,
                             COALESCE(SUM(ligne_commande.quantite * ligne_commande.prix_unitaire), 0) AS chiffre_affaires
                      FROM commande
                      LEFT JOIN ligne_commande ON ligne_commande.id_commande = commande.id
                      WHERE date(commande.date_commande) = date('now', 'localtime')";
```

---

## Étape 7 : Profil et paramètres

- [ x ] Modification du nom et de l'e-mail
- [ x ] Changement de mot de passe avec saisie de l'ancien
- [ x ] Aucun champ « rôle » accepté dans une requête de profil
- [ x ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** dans le code on prend d'abord dans la base l'utilisateur non modifier puis on prend son role et son id et enfin on fais la modification avec son id et role inchange, donc il est impossible de modifier le role meme via curl aussi car le code ne prend que le nom, le prenom et l'email

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ x ] Retour arrière et rafraîchissement sans perte de contexte
- [ x ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ x ] État « liste vide » avec consigne
- [ x ] Aucune trace technique affichée à l'utilisateur
- [ x ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ x ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ x ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ x ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ x ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ x ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ x ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ x ] S'inscrire, puis se connecter
- [ x ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ x ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ x ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ x ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ x ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ x ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| toutes les etapes | copilot | Peut tu me creer la page ... contenant ... , fais seulement la page mais ne le dynamise pas encore, et met des donnees statiques pour faire des exemples dans la page | voir le rendu de la page dans le navigateur avec les donnees statiques | placement composants de la page (ex: placement des boutons, ...) |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

cote design de bouton. Le placement des boutons non coherente 

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

notion de validation sur flight 

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 003904) | Securite / Authentification / CRUD / Profil |
| Membre 2 (ETU 004015) | Pagination / dashboard / backoffice commande / Conception base |

---

## Bilan du binôme

**Points réussis :** presque toute

**Difficultés principales du projet :** la partie pagination, seed les donnees  

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**  filtre flght , validation donnees flight

**Points à reprendre avec l'enseignant :** journal d action 
