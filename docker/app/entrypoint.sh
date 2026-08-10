#!/bin/sh
set -e

echo "==> Running Laravel setup..."

cd /var/www/html

# Generate application key if not set
if [ -z "$(grep '^APP_KEY=base64' .env)" ]; then
    php artisan key:generate --force
fi

# Wait for MariaDB to be ready (extra safety on top of healthcheck)
echo "==> Waiting for database..."
until php -r "new PDO('mysql:host=db;port=3306;dbname=fds_db', 'fds_user', 'fds_password');" 2>/dev/null; do
    sleep 2
done
echo "==> Database ready."

# Run migrations
php artisan migrate --force

# Run seeders only if the projects table is empty
COUNT=$(php artisan tinker --execute="echo App\Models\Project::count();" 2>/dev/null | tail -1)
if [ "$COUNT" = "0" ]; then
    echo "==> Seeding database..."
    php artisan db:seed --force
fi

# Clear and cache config for performance
php artisan config:cache
php artisan route:cache

echo "==> Setup complete. Starting PHP-FPM..."
exec php-fpm
