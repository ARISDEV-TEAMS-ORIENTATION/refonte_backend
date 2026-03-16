# AFPD Backend (Laravel 8 / PHP 8.0)

Ce projet a ete retrograde vers Laravel 8 afin de pouvoir fonctionner avec PHP 8.0.0.

## Prerequis
- PHP 8.0.x (8.0.0 OK)
- Composer 2
- MySQL (recommande) ou SQLite (tests)

## Installation
1. `composer install`
2. `cp .env.example .env`
3. Configurer les variables `DB_*` dans `.env`
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `php artisan storage:link`

## Lancer le serveur
- `php artisan serve`

## Notes
- `composer.lock` est regenere automatiquement a l'installation (il a ete supprime car il etait verrouille sur Laravel 12).
- Si tu as plusieurs PHP, verifie `php -v` et utilise le binaire PHP 8.0.0 pour composer (ex: `php /path/to/composer install`).
