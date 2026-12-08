# Game Store

Application PHP avec FlightPHP et SQLite.

## Installation

PHP 8.1 ou plus, les extensions `pdo_sqlite` et `mbstring`, et Composer sont nécessaires.

```bash
composer install
# Seulement si database/database.db n'existe pas encore :
php database/init.php
php -S localhost:8080 -t public
```

Ouvrir http://localhost:8080/register pour créer un compte, puis
http://localhost:8080/login pour se connecter. `/register.php` et `/login.php`
sont aussi disponibles via FlightPHP.

La connexion SQLite est configurée dans `app/config.php` et utilise
`database/database.db`. La variable d'environnement `DB_PATH` permet de choisir
un autre fichier. Le script d'initialisation utilise `database/schema-07-12-26.sql`
et refuse d'écraser une base existante.

L'inscription enregistre `nom_user`, `email` et le mot de passe haché (`mdp`)
dans la table `user`, avec le rôle `Utilisateur`. La connexion utilise l'email
et le mot de passe, puis conserve l'utilisateur en session. La page de connexion
affiche alors un message de bienvenue et un bouton de déconnexion.

Les pages utilisent les fichiers Bootstrap locaux dans `public/css` et `public/js`.
