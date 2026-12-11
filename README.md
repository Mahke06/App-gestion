# Game Store

Application PHP avec FlightPHP et SQLite.

## Installation

PHP 8.1 ou plus, les extensions `pdo_sqlite` et `mbstring`, et Composer sont nécessaires.

```bash
composer install
php -S localhost:8080 -t public
```

Ouvrir http://localhost:8080 pour l’accueil. Le catalogue est disponible sur
`/games` et les fiches produit sur `/product/1` (remplacer `1` par l’identifiant).
Utiliser `/register` pour créer un compte et `/login` pour se connecter.
Les requêtes passent par `public/index.php`, puis les routes définies dans
`app/routes.php` appellent le contrôleur qui affiche la vue correspondante.

La connexion SQLite est configurée dans `app/config.php` et utilise
`database/database.db`. La variable d'environnement `DB_PATH` permet de choisir
un autre fichier. La base est à importer manuellement depuis
`database/schema.sql`, puis `database/seed.sql`, si elle n'est pas encore présente.
Le seed contient 115 jeux et des prix en ariary. Les sauvegardes locales dans `database/backups/` sont ignorées par Git.

L'inscription enregistre `nom_user`, `email` et le mot de passe haché (`mdp`)
dans la table `user`, avec le rôle `Utilisateur`. La connexion utilise l'email
et le mot de passe, puis conserve l'utilisateur en session. Après connexion,
l’utilisateur arrive sur l’accueil. La déconnexion se trouve dans le profil.

Les pages utilisent les fichiers Bootstrap locaux dans `public/css` et `public/js`.

L’accueil présente deux sélections aléatoires, gardées pendant 10 affichages
par visiteur avant un nouveau tirage. Les prix restent à jour et un jeu supprimé
est retiré immédiatement. Le catalogue permet de rechercher
un jeu et de filtrer par catégorie ou plateforme, avec 21 résultats par page.
Les descriptions sont stockées en texte brut et échappées à l’affichage.
Le titre « Présentation » est défini dans la vue produit.
Les images restent facultatives ; aucune commande ni paiement n’est créé depuis ces pages.

Le panier est conservé en session dans une fenêtre flottante. « Valider mon
panier » envoie `POST /orders`, enregistre immédiatement une commande En attente
avec ses lignes et leurs prix unitaires, puis vide le panier. La page
`/orders/{id}` affiche cette commande déjà enregistrée, avec Modifier, Annuler
et Payer. Les anciennes pages `/cart` et `/cart/confirmation` ont été retirées.
Les tentatives répétées avec le même jeton renvoient la même commande.
L’annulation et le paiement demandent confirmation dans une fenêtre du site.
Le paiement affiche une animation, puis passe la commande au statut Payée, sans
débit bancaire. Une commande annulée a un total de 0 Ar ; les quantités et prix
d’origine restent conservés dans ses lignes. Seuls les jeux des commandes
payées rejoignent la bibliothèque.

La liste des commandes se filtre par date de début, date de fin et statut.
Les gestionnaires et admins peuvent aussi choisir un client, y compris un client
supprimé pour retrouver ses anciennes commandes. Un utilisateur ne voit que ses
propres commandes et n’a pas de filtre client. Le tri propose les dates récentes
ou anciennes et les montants croissants ou décroissants. Les dates utilisent
l’heure de Madagascar et la date de fin est incluse. Les sélections s’appliquent
directement et restent conservées dans la pagination.

Les routes privées utilisent `app/middlewares/AuthMiddleware.php` : profil,
bibliothèque et commandes pour les comptes connectés ; panier, confirmation et
paiement pour le rôle Utilisateur ; gestion des clients et tableau de bord pour
les gestionnaires et admins. Ceux-ci peuvent aussi modifier et annuler les
commandes en attente. Le middleware relit le compte et son rôle
en base, redirige les visiteurs vers la connexion et renvoie 401/403 en JSON
pour les requêtes API. Les contrôles CSRF et de propriété restent dans les contrôleurs.

Les commandes ont un `id_statut` lié à `statut_commande` (En attente, Payée,
Annulée) et une date `created_at` enregistrée automatiquement en UTC. La structure
complète est définie directement dans `database/schema.sql`, sans `ALTER` ni
`UPDATE`. Les rôles, statuts et jeux sont ajoutés par `database/seed.sql`.

Le journal des actions utilise l’entité `app/entities/AuditLog.php` et
`AuditLogRepository`. Il garde l’auteur (`id_user`), l’action et l’élément concerné
(`activite`), un commentaire facultatif et la date. Les suppressions de clients,
jeux et catégories proposent un champ commentaire avant confirmation. Les
créations et modifications de gestion, les changements de compte et les actions
sur les commandes y sont aussi enregistrés. Les paiements sont exclus du journal.
L’action et son entrée dans le journal sont enregistrées dans la même transaction.

Les suppressions de `product`, `category` et `customer` sont logiques : la ligne
reste en base avec `deleted_at` en UTC et `id_statut=2` (Supprimé), lié à la table
`statut`. Les lignes actives ont `id_statut=1` (Actif) et `deleted_at` vide. Le
schéma impose la cohérence des deux colonnes. Ces statuts sont distincts de
`statut_commande`, qui décrit le paiement et l’annulation des commandes.
Les éléments supprimés disparaissent des listes actives et du panier. Les
commandes, les prix enregistrés et les images sont conservés. Les propriétaires
peuvent encore consulter les jeux déjà achetés. Les jeux actifs d’une catégorie
doivent être réaffectés avant sa suppression. La corbeille sera gérée plus tard.

Vérification des commandes, filtres et suppressions, sans toucher à la base de travail :

```bash
php tests/orders-and-deletion.php
php tests/order-filters.php
```
