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

Pour l'alerte retard , pour nous notre livraison est instantanee parce qu'on vend des jeux videos remient direct apres paiement, mais c'est sur le paiement qu'on met notre alerte retard.

## Comptes de démonstration
Email : user@gs.test
MotDePasse : DemoUser2026!
Role : Utilisateur

Email : gestionnaire@gs.test
MotDePasse : DemoManager2026!
Role : Gestionnaire

Email : admin@gs.test
MotDePasse : DemoAdmin2026!
Role : Admin