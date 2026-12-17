#!/bin/sh
set -e

# Enlace de storage y migraciones
php artisan storage:link || true
php artisan migrate --force

# Cachés de producción
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"