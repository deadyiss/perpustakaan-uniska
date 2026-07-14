#!/bin/sh
set -e

# Generate app key jika belum ada
php artisan key:generate --force

# Cache config, route, view
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan migrate
php artisan migrate --force

# Start PHP-FPM di background
php-fpm -D

# Start Nginx di foreground
nginx -g "daemon off;"
