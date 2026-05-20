#!/bin/sh

# Run migrations
php artisan migrate --force

# Cache configuration, routes, and views for production optimization
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start Supervisor to run PHP-FPM, Nginx, Queue Workers, and Reverb
exec /usr/bin/supervisord -c /etc/supervisord.conf
