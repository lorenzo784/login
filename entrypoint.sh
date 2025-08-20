#!/bin/sh
set -e


# Ejecutar migraciones y seeders
php artisan migrate --force
php artisan db:seed --force

php artisan storage:link

# Iniciar Laravel
php artisan serve --host=0.0.0.0 --port=8000
