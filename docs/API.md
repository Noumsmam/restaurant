# API des commandes

Dans les exemples, l'URL de base est `http://localhost:8000`. Les réponses sont là pour illustrer : les identifiants, les dates et les données varieront selon votre base. Pour les corps de requête, utilisez les identifiants de tables et de plats qui existent chez vous.

## Version 1 : `/api/v1`

Cette version reste disponible pour que les clients existants continuent de fonctionner. Toutes ses routes renvoient les en-têtes `Deprecation: true`, `Sunset` et `Link`, pour signaler qu'elle est appelée à disparaître.

| Verbe | Adresse | Description | Codes de retour |
|---|---|---|---|
| `GET` | `/api/v1/commandes` | Liste les commandes (sans pagination). | `200`, `500` |
| `GET` | `/api/v1/commandes/{id}` | Renvoie une commande et ses lignes. | `200`, `404`, `500` |
| `POST` | `/api/v1/commandes` | Crée une commande. | `201`, `400`, `500` |
| `PUT` | `/api/v1/commandes/{id}` | Remplace la table et les lignes d'une commande. | `200`, `400`, `404`, `500` |
| `DELETE` | `/api/v1/commandes/{id}` | Supprime logiquement une commande. | `204`, `404`, `500` |

Si l'identifiant demandé n'existe pas, vous recevez un `404` avec `{"erreur":"Commande introuvable"}`. C'est aussi un `404` en JSON si vous appelez un chemin d'API qui n'existe pas, et un `405` si le verbe utilisé n'est pas autorisé sur la route.

### Exemples

**Lister les commandes**

```bash
curl -i http://localhost:8000/api/v1/commandes
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

[{"id":1,"id_table":1,"libelle":"En attente","date_commande":"2026-12-18 09:15:00"}]
```

**Lire une commande**

```bash
curl -i http://localhost:8000/api/v1/commandes/1
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"commande":{"id":1,"id_table":1,"statut":"En attente","date_commande":"2026-12-18 09:15:00"},"lignes":[{"id_plat":34,"plat":"Nuggets de poulet","quantite":2,"prix_unitaire":9000},{"id_plat":2,"plat":"Jus Le Fruit au verre","quantite":1,"prix_unitaire":3000}]}
```

**Créer une commande**

```bash
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H 'Content-Type: application/json' \
  -d '{"idTable":1,"lignes":[{"idPlat":1,"quantite":2}],"idUser":1}'
```

```http
HTTP/1.1 201 Created
Content-Type: application/json

2
```

**Modifier une commande**

```bash
curl -i -X PUT http://localhost:8000/api/v1/commandes/1 \
  -H 'Content-Type: application/json' \
  -d '{"idTable":2,"lignes":[{"idPlat":1,"quantite":2}]}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

true
```

**Supprimer une commande**

```bash
curl -i -X DELETE http://localhost:8000/api/v1/commandes/1
```

```http
HTTP/1.1 204 No Content
```

## Version 2 : `/api/v2`

| Verbe | Adresse | Description | Codes de retour |
|---|---|---|---|
| `GET` | `/api/v2/commandes` | Liste les commandes ; accepte `page`, `limit` et `statut`. | `200`, `500` |
| `GET` | `/api/v2/commandes/{id}` | Renvoie une commande présentée au format v2. | `200`, `404`, `500` |
| `POST` | `/api/v2/commandes` | Crée une commande. | `201`, `400`, `500` |
| `PUT` | `/api/v2/commandes/{id}` | Remplace la table et les lignes d'une commande. | `200`, `400`, `404`, `500` |
| `DELETE` | `/api/v2/commandes/{id}` | Supprime logiquement une commande. | `204`, `404`, `500` |

Pour paginer la liste, envoyez `page` et `limit` ensemble. Le filtre `statut` doit reprendre exactement le libellé enregistré, par exemple `En attente` ou `Payée`. Autre différence avec la v1 : les lectures v2 enveloppent le résultat dans un objet `data`.

### Exemples

**Lister (pagination et filtre facultatifs)**

```bash
curl -i 'http://localhost:8000/api/v2/commandes?page=1&limit=10&statut=Pay%C3%A9e'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"data":[{"id":2,"idTable":2,"statut":"Payée","date_commande":"2026-12-19 10:30:00","lignes":[{"idPlat":42,"plat":"Porc caramélisé","quantite":1,"prix_unitaire":{"valeur":20000,"devise":"MGA"}},{"idPlat":3,"plat":"Eau Vive 50cl","quantite":2,"prix_unitaire":{"valeur":2500,"devise":"MGA"}}]}],"meta":{"total":1}}
```

**Lire une commande**

```bash
curl -i http://localhost:8000/api/v2/commandes/1
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"data":{"id":1,"idTable":1,"statut":"En attente","date_commande":"2026-12-18 09:15:00","lignes":[{"idPlat":34,"plat":"Nuggets de poulet","quantite":2,"prix_unitaire":{"valeur":9000,"devise":"MGA"}},{"idPlat":2,"plat":"Jus Le Fruit au verre","quantite":1,"prix_unitaire":{"valeur":3000,"devise":"MGA"}}]}}
```

**Créer une commande**

```bash
curl -i -X POST http://localhost:8000/api/v2/commandes \
  -H 'Content-Type: application/json' \
  -d '{"idTable":1,"lignes":[{"idPlat":1,"quantite":2}],"idUser":1}'
```

```http
HTTP/1.1 201 Created
Content-Type: application/json

2
```

**Modifier une commande**

```bash
curl -i -X PUT http://localhost:8000/api/v2/commandes/1 \
  -H 'Content-Type: application/json' \
  -d '{"idTable":2,"lignes":[{"idPlat":1,"quantite":2}]}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

true
```

**Supprimer une commande**

```bash
curl -i -X DELETE http://localhost:8000/api/v2/commandes/1
```

```http
HTTP/1.1 204 No Content
```

## Ce qui change entre la v1 et la v2

Ce tableau reprend le cahier des changements de la partie 7.

| Changement | v1 | v2 |
|---|---|---|
| Enveloppe de la réponse | Tableau JSON direct : `[ {...}, {...} ]` | Objet `{ "data": [...], "meta": {...} }` |
| Nom du champ date | `date_cmd` | `date_commande` |
| Forme du montant | Nombre, par exemple `15000` | Objet `{ "valeur": 15000, "devise": "MGA" }` |
| Pagination | Aucune | `?page=1&limite=10` et métadonnées `meta` |
| Filtre | Aucun | `?statut=payee` |
| Format d'erreur | `{ "erreur": "..." }` | `{ "erreur": { "code": "VALIDATION", "message": "...", "champs": {...} } }` |

**Attention, l'implémentation actuelle s'écarte du cahier des charges.** Le modèle du restaurant fonctionne avec `id_table`, `statut`, `date_commande` et des lignes de commande, pas avec les champs génériques `client`, `montant` et `date_cmd` prévus au départ. De plus, la liste v2 attend `limit` (et non `limite`) et ne renvoie pour l'instant que `meta.total`. Enfin, les erreurs v2 n'ont pas encore le format structuré décrit dans le tableau. Les exemples ci-dessus montrent donc ce que les contrôleurs renvoient réellement aujourd'hui.

## Calendrier de fin de vie de la v1

- **Dépréciation annoncée le 17 décembre 2026.** Dès cette date, les réponses v1 portent l'en-tête `Deprecation: true`.
- **Retrait (`Sunset`) le 30 juin 2027 à 23:59:59 GMT** (`Wed, 30 Jun 2027 23:59:59 GMT`).
- **Version de remplacement :** l'en-tête `Link` pointe vers elle avec `</api/v2>; rel="successor-version"`.

## Conseils pour migrer

Commencez par rediriger vos appels de `/api/v1` vers `/api/v2`, puis adaptez votre code pour lire les résultats dans l'enveloppe `data`. Pensez ensuite à vérifier les champs de date et les montants, qui suivent le contrat v2. Pour la liste, utilisez `page`, `limit` et, si besoin, `statut`. Avant de basculer en production, testez bien les cas d'erreur et les opérations d'écriture sur un environnement de test.