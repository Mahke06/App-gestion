# Suivi — TP Webservices REST avec versions

**Binôme** : sae-x3d/Mahke06
**Classe / promotion** : S5 / P18
**Dépôt Git** : https://github.com/Mahke06/App-gestion 

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | À faire | | |
| 1 | Isoler le modèle | Fait | Model deja present | |
| 2 | Première route API v1 | Fait | 15 minutes | feat(api): GET /api/v1/commandes |
| 3 | Codes HTTP et erreurs JSON | Fait | 10 minutes | feat(api): réponses d'erreur JSON |
| 4 | POST, PUT, DELETE | Fait | 1 h 15 | feat(api): création, modification, suppression |
| 5 | Validation et format d'erreur v1 | Fait | 45 minutes | feat(api): validation partagée |
| 6 | Pourquoi versionner (exercice) | Fait | | |
| 7 | Version 2 | En cours | | |
| 8 | Dépréciation de la v1 | Fait | 5 minutes | feat(api): dépréciation de la v1 |
| 9 | Documentation | En cours | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
curl -i http://localhost:8080/api/v1/commandes
HTTP/1.1 200 OK
Content-Type: application/json

[]
```

### Partie 3 — 404 JSON

```
curl -i http://localhost:8080/api/v1/commandes/99999
HTTP/1.1 404 Not Found
Content-Type: application/json

{"erreur":"Commande introuvable"}

curl -i http://localhost:8080/api/v1/inconnu
HTTP/1.1 404 Not Found
Content-Type: application/json

{"erreur":"Route introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
curl -i -X POST http://localhost:8080/api/v1/commandes -H 'Content-Type: application/json' -d '{"id_customer":1,"quantities":{"1":1}}'
HTTP/1.1 201 Created
Location: /api/v1/commandes/1
{"id_order":1,"total":277000}

curl -i -X PUT http://localhost:8080/api/v1/commandes/1 -H 'Content-Type: application/json' -d '{"quantities":{"1":2}}'
HTTP/1.1 200 OK
{"id_order":1,"statut":"En attente","total":554000,...}

curl -i -X DELETE http://localhost:8081/api/v1/commandes/1
HTTP/1.1 204 No Content
```

### Partie 5 — Validation (400)

```
curl -i -X POST http://localhost:8080/api/v1/commandes -H 'Content-Type: application/json' -d '{"id_customer":1,"quantities":{"1":-5}}'
HTTP/1.1 400 Bad Request
Content-Type: application/json

{"erreur":"Chaque quantite doit etre comprise entre 0 et 99."}
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 7 — Référence de non-régression v1

Le script `tests/v1.sh` enregistre les réponses actuelles de la v1 dans `tests/reference/v1/`.
Les six appels ont été exécutés, puis comparés une seconde fois : les réponses correspondaient.
Après les changements du modèle et l'ajout du présentateur v1, les six réponses correspondent
toujours aux références.

```sh
./tests/v1.sh record
# Enregistre les six réponses de référence

./tests/v1.sh compare
# Les six réponses de la v1 correspondent aux références.
```

Réponses de référence obtenues : liste `200`, lecture `404`, identifiant absent `404`,
création avec données manquantes `400`, client absent `400`, suppression d'un identifiant absent `404`.
La base de test ne contient pas de client ou de commande utilisable : les réponses de création et
de suppression réussies (`201` et `204`) restent à tester avec des données adaptées.

### Partie 7 — API v2

```sh
BASE_URL=http://localhost:8081 ./tests/v2.sh
liste : 200
pagination : 200
filtre : 200
lecture_absente : 404
creation_invalide : 400
suppression_absente : 404
route_inconnue : 404
Les sept appels v2 ont reçu le code attendu et une réponse JSON valide.
```

Les opérations d'écriture ont aussi été vérifiées avec une copie temporaire de la base contenant
un client de test : création `201`, modification `200`, suppression `204`.

Exemple de liste avec filtre et pagination :

```sh
curl -i 'http://localhost:8081/api/v2/commandes?page=1&limite=5&statut=En%20attente'
HTTP/1.1 200 OK
Content-Type: application/json

{"data":[],"meta":{"page":1,"limite":5,"total":0}}
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
curl -i http://localhost:8080/api/v1/commandes
HTTP/1.1 200 OK
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"

curl -i http://localhost:8080/api/v9/commandes
HTTP/1.1 404 Not Found
Content-Type: application/json
{"erreur":"Route introuvable"}
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Classement | Pourquoi |
|---|---|---|---|
| 1 | Ajouter le champ `email` | Compatible | Les anciens clients peuvent continuer à lire les champs qu’ils connaissent. |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Un client qui cherche `date_cmd` ne trouvera plus le champ. (Champs dans le schema : `created_at`)|
| 3 | Transformer `montant` en objet `{valeur, devise}` | Cassant | Les clients qui attendent un nombre recevront un objet à la place. |
| 4 | Ajouter le paramètre facultatif `?statut=` | Compatible | Les anciens appels fonctionnent toujours sans ce paramètre. |
| 5 | Entourer la liste dans un objet `{ "data": [...] }` | Cassant | Les clients qui s’attendent à recevoir une liste directement ne pourront plus la lire de la même façon. |
| 6 | Renvoyer `404` au lieu d’une liste vide | Cassant | Un client qui attend une réponse normale avec une liste vide recevra maintenant une erreur. |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Les deux versions lisent les commandes avec `OrderModel`. Seuls les présentateurs changent la forme
des données renvoyées.

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

La règle se modifie dans `OrderModel::valider()`, donc dans un seul fichier. Les contrôleurs
réutilisent déjà cette validation.

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

Le filtre facultatif `?statut=` aurait pu être ajouté à la v1 : les anciens appels auraient
continué à fonctionner sans lui. On le garde pour la v2 afin de montrer les deux versions côte
à côte et de laisser la v1 stable.

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | Oui | |
| Un élément | Oui (l'identifiant testé est absent) | |
| Élément inexistant (404) | Oui | |
| Création | Oui (cas invalide 400; succès 201 à tester avec un client existant) | |
| Validation (400) | Oui | |
| Suppression | Oui (identifiant absent 404; succès 204 à tester) | |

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
| 7 | ChatGPT | Aide sur les tests v1 et l'ajout de l'API v2 | Adaptée au modèle et aux routes du projet | Vérification PHP, `tests/v1.sh` et `tests/v2.sh` |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

Le premier exemple de création supposait qu'un client existait dans la base. Ce n'était pas le cas,
donc il ne pouvait pas tester une création réussie. Les appels ont été adaptés pour vérifier des
réponses d'erreur reproductibles sans modifier la base.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


