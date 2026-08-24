#!/bin/sh
set -e

# Ensure the SQLite database file exists before migrating
if [ "$DB_CONNECTION" = "sqlite" ]; then
    touch "${DB_DATABASE:-/var/www/html/database/database.sqlite}"
fi

# Generate APP_KEY only if not already set via environment
if [ -z "$APP_KEY" ]; then
    echo "WARNING: APP_KEY is not set. Set it in your compose environment for stable sessions across restarts."
fi

# Copy the baked-in public/ files into the shared volume nginx reads from.
# Safe to run every start — public/ is stateless, generated at build time.
cp -r /var/www/html/public/. /var/www/html/public_shared/

php artisan storage:link --force || true
php artisan migrate --force
php artisan db:seed --class=AdminUserSeeder --force || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 database

exec "$@"
