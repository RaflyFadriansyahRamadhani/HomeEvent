#!/bin/bash
set -e

PORT="${PORT:-80}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# The demo database ships in the image; Render's disk is ephemeral, so it is
# recreated from the committed copy on every boot.
if [ ! -f database/database.sqlite ]; then
    cp database/database.sqlite.dist database/database.sqlite 2>/dev/null || touch database/database.sqlite
fi

if [ -z "${APP_KEY}" ]; then
    export APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
fi
export APP_URL="${APP_URL:-http://localhost:${PORT}}"

mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache database

php artisan config:cache
php artisan route:cache

exec apache2-foreground
