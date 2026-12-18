# API des commandes

Adresse locale : `http://localhost:8080`.

| Methode | Route | Action | Reponses |
|---|---|---|---|
| GET | `/api/v1/commandes` | Liste les commandes. | 200 |
| GET | `/api/v1/commandes/{id}` | Affiche une commande. | 200, 404 |
| POST | `/api/v1/commandes` | Cree une commande. | 201, 400 |
| PUT | `/api/v1/commandes/{id}` | Modifie une commande en attente. | 200, 400, 404 |
| DELETE | `/api/v1/commandes/{id}` | Annule une commande en attente. | 204, 400, 404 |

Les exemples POST et PUT utilisent les champs du projet : `id_customer` et `quantities`

## Exemples
```sh
curl -i http://localhost:8080/api/v1/commandes
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

[]
```

Lire une commande absente :

```sh
curl -i http://localhost:8080/api/v1/commandes/99999
```

```http
HTTP/1.1 404 Not Found
{"erreur":"Commande introuvable"}
```

Creer une commande :

```sh
curl -i -X POST http://localhost:8080/api/v1/commandes \
  -H 'Content-Type: application/json' \
  -d '{"id_customer":1,"quantities":{"1":1}}'
```

```http
HTTP/1.1 201 Created
Location: /api/v1/commandes/1
{"id_order":1,"total":277000}
```

Modifier ses quantites :

```sh
curl -i -X PUT http://localhost:8080/api/v1/commandes/1 \
  -H 'Content-Type: application/json' \
  -d '{"quantities":{"1":2}}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

Annuler une commande en attente :

```sh
curl -i -X DELETE http://localhost:8080/api/v1/commandes/1
```

```http
HTTP/1.1 204 No Content
```

Une adresse API inconnue renvoie une erreur JSON :

```sh
curl -i http://localhost:8080/api/v1/inconnu
```

```http
HTTP/1.1 404 Not Found
{"erreur":"Route introuvable"}
```

## API v2

La v2 utilise une enveloppe `data` et `meta`. La liste accepte `page` (1 par défaut),
`limite` (10 par défaut, maximum 100) et `statut` (par exemple `En attente`, `Payée` ou
`Annulée`). `montant` est présenté avec sa devise et `created_at` devient `date_commande`.

| Methode | Route | Action | Reponses |
|---|---|---|---|
| GET | `/api/v2/commandes` | Liste paginée, filtrable par statut. | 200 |
| GET | `/api/v2/commandes/{id}` | Affiche une commande. | 200, 404 |
| POST | `/api/v2/commandes` | Cree une commande. | 201, 400 |
| PUT | `/api/v2/commandes/{id}` | Modifie les quantites d'une commande en attente. | 200, 400, 404 |
| DELETE | `/api/v2/commandes/{id}` | Annule une commande en attente. | 204, 400, 404 |

Lister les commandes (avec filtre et pagination) :

```sh
curl -i 'http://localhost:8080/api/v2/commandes?page=1&limite=5&statut=En%20attente'
```

```json
{
  "data": [],
  "meta": {"page": 1, "limite": 5, "total": 0}
}
```

Lire une commande :

```sh
curl -i http://localhost:8080/api/v2/commandes/1
```

Une commande existante est renvoyée dans `data`, avec `montant` sous la forme
`{"valeur": 277000, "devise": "MGA"}` et sa date sous le champ `date_commande`.
Si elle n'existe pas, la réponse est `404` :

```json
{"erreur":{"code":"NOT_FOUND","message":"Commande introuvable","champs":{}}}
```

Créer une commande (utiliser un identifiant client existant) :

```sh
curl -i -X POST http://localhost:8080/api/v2/commandes \
  -H 'Content-Type: application/json' \
  -d '{"id_customer":1,"quantities":{"1":1}}'
```

La réponse de succès est `201`, comprend l'en-tête `Location` et renvoie la commande dans `data` :

```http
HTTP/1.1 201 Created
Location: /api/v2/commandes/12
```

```json
{"data":{"id":12,"client":"Client exemple","montant":{"valeur":277000,"devise":"MGA"},"statut":"En attente","date_commande":"2026-12-18 09:27:48","lignes":[{"id_produit":1,"nom":"The Legend of Zelda: Breath of the Wild","quantite":1,"prix_unitaire":{"valeur":277000,"devise":"MGA"}}]},"meta":{}}
```

Une erreur de validation utilise ce format :

```json
{
  "erreur": {
    "code": "VALIDATION",
    "message": "Les données envoyées sont invalides.",
    "champs": {"quantities": "Ajoutez au moins un article."}
  }
}
```

Modifier une commande en attente :

```sh
curl -i -X PUT http://localhost:8080/api/v2/commandes/12 \
  -H 'Content-Type: application/json' \
  -d '{"quantities":{"1":2}}'
```

La réponse `200` contient la commande mise à jour dans `data`, au même format que la réponse
de lecture :

```json
{"data":{"id":12,"client":"Client exemple","montant":{"valeur":554000,"devise":"MGA"},"statut":"En attente","date_commande":"2026-12-18 09:27:48","lignes":[{"id_produit":1,"nom":"The Legend of Zelda: Breath of the Wild","quantite":2,"prix_unitaire":{"valeur":277000,"devise":"MGA"}}]},"meta":{}}
```

Annuler une commande :

```sh
curl -i -X DELETE http://localhost:8080/api/v2/commandes/12
```

La réponse d'annulation réussie est `204 No Content`, sans corps. Les deux opérations répondent
avec une erreur structurée `404` si l'identifiant n'existe pas.

### Différences v1 / v2

| Élément | v1 | v2 |
|---|---|---|
| Réponse de liste | Tableau JSON direct | Objet `{ "data": [...], "meta": {...} }` |
| Date | `created_at` | `date_commande` |
| Montant | Nombre | Objet avec `valeur` et `devise` (`MGA`) |
| Pagination | Aucune | `?page=1&limite=10`, total dans `meta` |
| Filtre | Aucun | `?statut=Payée` (ou un autre statut existant) |
| Erreurs | `{ "erreur": "..." }` | `{ "erreur": { "code", "message", "champs" } }` |

### Conseil de migration

Lire les données depuis `data` et la pagination depuis `meta`. Renommer `created_at` en
`date_commande` côté client et lire le montant dans `montant.valeur` avec sa devise. Tester les
erreurs v2 via `erreur.code`, `erreur.message` et `erreur.champs` avant de retirer la prise en
charge de la v1.

## Deprecation

La v1 a ete depreciee le **18 decembre 2026**. Son retrait est prevu le **30 juin 2027 a 23:59:59 GMT**. 
