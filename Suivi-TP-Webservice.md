# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004015/ETU003904
**Classe / promotion** : p18 B
**Dépôt Git** : https://github.com/Noumsmam/restaurant/tree/etape-1-webservice

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait |40 min | |
| 1 | Isoler le modèle | Fait | 10 min | |
| 2 | Première route API v1 | Fait | 30 min | feat(api): GET /api/v1/commandes |
| 3 | Codes HTTP et erreurs JSON | Fait | 5 min | feat(api): GET /api/v1/commandes |
| 4 | POST, PUT, DELETE | Fait | 15 min | feat(api): création, modification, suppression |
| 5 | Validation et format d'erreur v1 | Fait | 5 min | feat(api): validation partagée |
| 6 | Pourquoi versionner (exercice) | À faire | | |
| 7 | Version 2 | À faire | | |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).


### Partie 2 — `GET /api/v1/commandes`

```
curl -i http://localhost:8080/api/v1/commandes
HTTP/1.1 200 OK
Host: localhost:8080
Date: Tue, 15 Dec 2026 08:03:53 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=6021ffee54; expires=Wed, 15 Dec 2027 14:03:53 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

[{"id":2,"id_table":3,"libelle":"En attente","date_commande":"2026-12-11 17:07:24"},{"id":1,"id_table":1,"libelle":"En attente","date_commande":"2026-12-11 12:03:46"}]```

### Partie 3 — 404 JSON

```
curl -i http://localhost:8080/api/v1/commandes/99999
HTTP/1.1 404 Not Found
Host: localhost:8080
Date: Tue, 15 Dec 2026 08:04:21 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=8ded3ef4db; expires=Wed, 15 Dec 2027 14:04:21 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"Commande introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
HTTP/1.1 201 Created
Host: localhost:8000
Date: Tue, 15 Dec 2026 16:36:47 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=7e4c511785; expires=Wed, 15 Dec 2027 22:36:47 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

```

### Partie 5 — Validation (400)

```
curl -i -X POST "http://localhost:8000/api/v1/commandes" \
  -H "Content-Type: application/json" \
  -d '{
    "idTable": 4,
    "idUser": 1,
    "lignes": [
      {
        "idPlat": 1,
        "quantite": -2,
        "prixUnitaire": 15000
      },
      {
        "idPlat": 7,
        "quantite": 1,
        "prixUnitaire": 8500
      }
    ]
  }'
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 17:08:20 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=5112e7e3d8; expires=Wed, 15 Dec 2027 23:08:20 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"Une quantite invalide a ete fournie"}

```

### Partie 7 — Liste v2 avec pagination et filtre

```
curl -i -s "http://localhost:8000/api/v2/commandes?page=1&limit=2&statut=En%20attente"
HTTP/1.1 200 OK
Host: localhost:8000
Date: Wed, 16 Dec 2026 12:29:30 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=7326c95a5e; expires=Thu, 16 Dec 2027 18:29:30 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"data":[{"id":3,"idTable":4,"statut":"En attente","date_commande":"2026-12-15 11:51:09","lignes":[{"idPlat":1,"plat":"Jus Le Fruit 1L","quantite":2,"prix_unitaire":{"valeur":8000,"devise":"MGA"}},{"idPlat":7,"plat":"STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - Canette 33cl","quantite":1,"prix_unitaire":{"valeur":4500,"devise":"MGA"}}]},{"id":2,"idTable":3,"statut":"En attente","date_commande":"2026-12-11 17:07:24","lignes":[{"idPlat":11,"plat":"STAR / World Cola / Caprice Orange / Caprice Ananas / Bonbon Anglais - 1,5L","quantite":2,"prix_unitaire":{"valeur":8000,"devise":"MGA"}},{"idPlat":43,"plat":"Bol renvers\u00e9 mixte","quantite":3,"prix_unitaire":{"valeur":20000,"devise":"MGA"}}]}],"meta":{"total":2}}

```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | Compatible | le client utilise toujours les anciens champs qui sont encore correct donc l'ajout du champ email ne casse pas |
| 2 | Renommer `date_cmd` en `date_commande` | cassant | le client ne reconnait plus la date de la commande car elle a utilise date_cmd mais non pas date_commande |
| 3 | Passer `montant` à un objet `{valeur, devise}` | cassant | le client tombe en panne car pour le montant le client attent une variable de type int mais non pas un objet {valeur, devise} |
| 4 | Ajouter le paramètre facultatif `?statut=` | Compatible | le client peut toujours recevoir les memes donnees (inchanger)comme auparavant et aussi prendre status s'il le veut |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | Cassant | le client attend une liste directement, mais reçoit maintenant un objet |
| 6 | Renvoyer 404 au lieu d'une liste vide | Compatible | Une liste vide signifie qu'il n'y a pas cette ressource alors c'est a peu pres comme une erreur 404 donc ca devrait passer |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

L'API renvoie un tableau vide, oui c'est du JSON valide
…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Ce n'est pas necessaire car il y a les presentateurs v1 et v2 qui adaptent les donnees au format de leur version
…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**
Il faut modifier le code dans la fonction qui valide les commandes (CommandeModel.php) et modifier le controlleur de la commande au niveau de l'affichage des erreurs
…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**
Il s'agit de la pagination et du filtre. On ne l'a pas fait pour voir leurs evolutions distinct
…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | oui | |
| Un élément | oui | |
| Élément inexistant (404) | oui | |
| Création | oui | |
| Validation (400) | oui | |
| Suppression | oui | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| 7 | copilot | peut tu me creer le script .sh demande dans le .md | adaptee | test |
| 7 | copilot | peut tu m'ajouter la pagination et le filtre a la fonction getAllCommande dit dans le .md | adaptee | curl |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| 4015 | partie 2/3/8/doc | |
| 3904 | | partie 4/5/6/7 |

---

## 9. Bilan

**Trois notions retenues :**

1. notion de deprecation
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


