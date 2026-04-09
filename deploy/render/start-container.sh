#!/usr/bin/env sh
set -eu

PORT_VALUE="${PORT:-10000}"

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY is missing. Set it in Render before starting the service."
    exit 1
fi

mkdir -p \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

sed "s/__PORT__/${PORT_VALUE}/g" /etc/nginx/templates/default.conf.template > /etc/nginx/http.d/default.conf

php artisan config:clear
php artisan storage:link || true
php artisan migrate --force
php artisan view:cache
php artisan config:cache

php-fpm -D
exec nginx -g "daemon off;"
