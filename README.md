# Game Store

Application web de gestion d'une boutique de jeux vidéo, realise en **PHP** avec
**FlightPHP** et **SQLite**. 

## Prérequis

| Outil | Version conseillée | Vérification |
|---|---|---|
| PHP | 8.1 ou plus (testé avec 8.5.8) | `php -v` |
| Extension SQLite | `pdo_sqlite` et `sqlite3` | `php -m \| grep sqlite` |
| Composer | 2.x (testé avec 2.10.2) | `composer --version` |

Aucun serveur MySQL n'est nécessaire : la base est un simple fichier SQLite.

## Installation Flight (option Composer)
1) Ouvrir un terminal dans le dossier du projet
2) Installer les dépendances :
```bash
composer install
```
> Si vous êtes offline, vous pouvez préparer le dossier `vendor/` une fois en ligne et le copier sur les PCs des étudiants.

## Configuration DB
1) Créer la base et la table : `database/schema.sql`
2) Configurer l’accès DB : `app/config.php`

## Lancement
- php -S localhost:8080 -t public