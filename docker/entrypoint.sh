#!/bin/sh

# Check if MONGODB_URI is set
if [ -z "$MONGODB_URI" ]; then
  echo "[ENTRYPOINT] WARNING: MONGODB_URI is empty or not set!"
else
  echo "[ENTRYPOINT] MONGODB_URI is present in environment."
fi

# Cache configuration, routes, and views first so that database connection variables are loaded
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Reset permissions on runtime generated files so www-data (Nginx/PHP-FPM) can read them
chown -R www-data:www-data bootstrap/cache storage
chmod -R 775 bootstrap/cache storage

# Run migrations using the updated configurations
php artisan migrate --force

# Start Supervisor to run PHP-FPM, Nginx, Queue Workers, and Reverb
exec /usr/bin/supervisord -c /etc/supervisord.conf
