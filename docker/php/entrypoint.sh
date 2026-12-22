#!/bin/sh
set -eu

cd /var/www/html

# Ensure persistent storage subdirectories exist (especially on fresh volume mount)
mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Ensure public/storage symlink points to storage/app/public
if [ ! -L public/storage ]; then
    rm -rf public/storage
    php artisan storage:link --no-interaction || ln -s /var/www/html/storage/app/public /var/www/html/public/storage
fi

# Discover packages if vendor cache is missing
if [ ! -f bootstrap/cache/packages.php ]; then
    php artisan package:discover --ansi --no-interaction || true
fi

# Optionally run migrations on startup when explicitly enabled
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

exec "$@"
