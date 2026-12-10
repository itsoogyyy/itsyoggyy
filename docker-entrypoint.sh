#!/usr/bin/env sh
set -eu

PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/data
[ -f /var/data/database.sqlite ] || touch /var/data/database.sqlite
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/data

php artisan migrate --seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
