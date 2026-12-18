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

## Deprecation

La v1 a ete depreciee le **18 decembre 2026**. Son retrait est prevu le **30 juin 2027 a 23:59:59 GMT**. 
