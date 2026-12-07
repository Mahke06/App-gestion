# Mini squelette FlightPHP MVC – Validation AJAX (PHP 7 + Bootstrap)

## Objectif
- Formulaire d’inscription avec **validation AJAX** (endpoint JSON) + **soumission finale** (POST classique).
- **Une seule source de vérité** des règles de validation côté serveur (`app/services/Validator.php`).

## Prérequis
- PHP 7.x
- MySQL
- Apache (XAMPP/WAMP/MAMP)
- FlightPHP installé (recommandé via Composer)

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
- php -S localhost:8080 public