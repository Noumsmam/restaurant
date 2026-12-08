# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | RL222-star |
| ETU 1 (numéro étudiant du membre 1) | ETU003904 |
| Membre 2 (nom, prénom) | Noumsmam |
| ETU 2 (numéro étudiant du membre 2) | ETU004015 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | resto |
| Adresse du dépôt Git | https://github.com/Noumsmam/restaurant/ |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 5 dec |
| 2 | Environnement installé | Terminé | 5 dec |
| 3 | Premier « Hello » avec Flight | Terminé | 5 dec |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | 7 dec |
| 5 | Modèle de données et base SQLite | Terminé | 5 dec |
| 6 | Première entité de bout en bout (clients) | Terminé | 5 dec |
| 7 | Authentification et rôles | Terminé | 5 dec |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [ x ] Contexte et nom du projet choisis
- [ x ] Dépôt Git partagé créé, les deux membres y ont accès
- [ ] `.gitignore` en place (au minimum `vendor/`)
- [ x ] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** <br>-Contexte et nom du projet choisis : Nous deux
<br>-Dépôt Git partagé créé, les deux membres y ont accès : 4015
<br>-Règles de travail écrites (branches, messages de commit) : Nous deux

**Difficultés rencontrées :** chercher le nom du projet

---

## Étape 2 : Environnement

- [ x ] PHP installé (version : 8.3.6)
- [ x ] Composer installé (version : 2.7.1)
- [ x ] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [ x ] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [ x ] FlightPHP installé
- [ x ] Une première route répond dans le navigateur
- [ x ] Choix de départ : minimal / squelette (barrer la mention inutile)
- [ x ] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Premierement le navigateur envoye une requete via un lien vers le framework, puis le framework verifie dans le route s'il y a un lien correspondant a celle envoye par le navigateur, si oui le framework execute la fonction associee au lien ,et c'est dans la fonction qu'il y a le code qui repond a la requete

---

## Étape 4 : Cahier des charges et note de recherche

- [ x ] Cahier des charges lu par les deux membres
- [ x ] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ x ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| creer commande | … | x | … | x |
| liste commande | … | x | … | x |
| supprimer commande | … | … | … | x |
| payement | … | x | … | x |
| tableau de bord | … | … | … | x |




**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Authentification | pour stocker le mot de passe en doit le hasher. La difference entre session et jeton est qu un jeton est qu une session c est le server qui le stocke en memoir alors qu un jeton voyage avec l utilisateur | MDN session management |
| Autorisation | la difference entre authentification et autorisation est qu une authentification c est une verification d'identite d un utilisateur et une autorisation c est les permissions accordees a cette utilisateur. Pour verifier les droit il faut les verifier dans le filtre/middleware | OWASP Cheet sheet |
| Navigation | une route designe le chemin vers une page ou une action. Pour traiter une adresse inexistante il faut creer un chemin pour les erreurs et une page a afficher  | expressjs.com |
| Liste | une pagination cote server est necessaire si les donnees sont enorme mais cote client si les donnees sont petite | microsoft.com |



---

## Étape 5 : Modèle de données et base SQLite

- [ x ] Attributs, types, clés et contraintes définis pour chaque entité
- [ x ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ x ] Fichier `schema.sql` écrit
- [  ] Fichier `seed.sql` avec des données de démonstration
- [ x ] Base SQLite créée à partir des scripts
- [ x ] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

role (id, libelle)
utilisateur (id, nom, prenom, email, mot_de_passe, #id_role)
categorie (id, libelle, #id_mere)
plats (id, libelle, prix, #id_categorie)
resto_table (id, libelle)
status_commande (id, libelle)
commande (id, date_commande, #id_table, #id_status)
ligne_commande (id, quantite, prix_unitaire, #id_commande, #id_plat)

**Difficultés rencontrées :** la creation de la table categorie car il est possible qu une categorie contient plusieur sous categorie exemple boisson/whisky 

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ x ] | 5 dec | ETU004015 |
| Pagination | [ x ] | 7 dec | ETU004015 |
| Détail | [ x ] | 5 dec | ETU003904 |
| Page 404 pour un identifiant inexistant | [ x ] | 5 dec | ETU003904 |
| Formulaire de création avec validation côté serveur | [ x ] | 5 dec / 7 dec | les deux |
| Modification | [ x ] | 7 dec / 8 dec | ETU003904 |
| Suppression avec confirmation | [ x ] | 5 dec | ETU003904 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles
**Droits par rôle :**

|**Droits par rôle :**

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) | ux pistes de recherche commencées |
|---|---|---|---|---|
| Inscription | [ x ] | 5 dec | ETU003904 | Authentification |
| Connexion avec mot de passe haché | [ x ] | 5 dec | ETU003904 | authentification |
| Déconnexion | [ x ] | 5 dec | ETU003904 | authentification |
| Protection des pages selon le rôle | [ x ] | 5 dec | ETU003904 | autorisation |
| Contrôle des droits sur chaque route | [ x ] | 5 dec | ETU003904 | autorisation |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

- connexion avec une fausse adresse
- acces a un action non autorise
- injection sql 
- inspection sur formulaire  

---

## Étape 8 : Maquettes et retours visuels

- [  ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ x ] Messages de succès et d'erreur présents
- [ x ] État « liste vide » présent
- [  ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ x ] Dépôt Git propre, avec un historique de commits lisible
- [  ] `README` expliquant comment installer et lancer le projet
- [  ] Base SQLite créée par script
- [  ] Liste des clients affichée depuis la base

**Adresse du derux pistes de recherche commencées

**Droits par rôle :**nier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 5 dec | 2h | conception base |||
| 5dec | 2h | Authentification, autorisation, liste commande |  |  |
| 5 dec | 2h | crud plat / commande |||
| 5 dec | 5h  | top bar / page permission / pagination plat / routage || pagination  |
| 7 dec | 2h | profil / modifier mdp |||
| 7 dec| 1h30 | validation donnees |||
| 7 dec | 2h |dashboard / pagination dashboard ||
| 8 dec | 30min |supprimer plat ajustement + ajustement css ||| 
  


---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Securite / Authentification / CRUD / Profil |
| Membre 2 | Pagination / dashboard / backoffice commande / Conception base |

---

## Bilan du binôme

**Points réussis :** moitier du travail

**Difficultés principales du projet :** pagination et gestion de role 

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** routage avec filtre plus approfondie, filtre flight , validation flight, 

**Points à reprendre avec l'enseignant :** journal des actions 
