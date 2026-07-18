#!/bin/sh
set -e

echo "Running config:clear..."
php artisan config:clear

echo "Creating storage directories..."
mkdir -p storage/framework/cache/data
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache

echo "Setting permissions..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache || true

echo "Linking storage..."
php artisan storage:link || true

echo "Running migrations..."
php artisan migrate --force

echo "Running Production Admin Seeder..."
php artisan db:seed --class=ProductionAdminSeeder --force || true

echo "Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Starting server..."
exec php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
