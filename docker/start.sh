#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

sed -i "s/__PORT__/${PORT:-10000}/g" /etc/nginx/conf.d/default.conf

composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force
php artisan db:seed --force

chown -R www-data:www-data storage bootstrap/cache vendor

exec /usr/bin/supervisord -n -c /etc/supervisord.conf
