#!/usr/bin/env bash
set -e

# Sesuaikan port Apache dengan $PORT dari Render (default 80)
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Jalankan migrasi & cache Laravel
php artisan migrate --force

# Seed sesuai environment
if [ "${APP_ENV}" = "staging" ] && [ "${RUN_STAGING_SEED:-false}" = "true" ]; then
    php artisan db:seed --force
else
    php artisan db:seed --class=AdminUserSeeder --force
fi

php artisan storage:link || true
php artisan optimize

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground