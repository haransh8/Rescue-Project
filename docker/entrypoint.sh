#!/bin/sh

# Cache configuration, routes, and views first so that database connection variables are loaded
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations using the updated configurations
php artisan migrate --force

# Start Supervisor to run PHP-FPM, Nginx, Queue Workers, and Reverb
exec /usr/bin/supervisord -c /etc/supervisord.conf
