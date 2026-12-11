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

Le stock est conservé dans la table `stock`, avec une ligne par jeu. Le seed
prévoit 20 unités par jeu, modifiables par les gestionnaires et admins dans
la gestion des jeux. Une commande en attente ne réserve aucune unité.
Le paiement retire les quantités et change le statut dans une seule transaction.
Si le stock manque pour un article, tout est annulé et la commande reste en attente.
Un jeu sans stock reste visible avec la mention « Rupture de stock ».
Un formulaire de gestion ouvert avant un changement de stock doit être rechargé
pour éviter de remplacer la quantité actualisée par une ancienne valeur.

Les vérifications utilisent des bases temporaires :

```bash
php tests/orders-and-deletion.php
php tests/order-filters.php
php tests/stock.php
```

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

## Comptes de démonstration
Email :
MotDePasse :
Role :

Email :
MotDePasse :
Role :

Email :
MotDePasse :
Role :

Les gestionnaires et admins peuvent supprimer les jeux, catégories et plateformes.
Ces suppressions demandent confirmation et gardent les lignes et images en base.
Une catégorie ou plateforme contenant des jeux actifs reste protégée.
