#!/bin/sh
set -e
cd /var/www/html
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache public/uploads/products
chown -R www-data:www-data storage bootstrap/cache public/uploads || true
php artisan storage:link --force || true
php artisan migrate --force
php artisan config:cache
exec apache2-foreground
