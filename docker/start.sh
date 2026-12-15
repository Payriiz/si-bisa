#!/bin/sh
set -e

PORT="${PORT:-8000}"

sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

php artisan config:clear
php artisan storage:link --force || true
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force || true

exec apache2-foreground
