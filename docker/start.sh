#!/bin/sh
set -e
cd /var/www/html

php artisan config:clear
php artisan storage:link 2>/dev/null || true
php artisan migrate --force

# Seed demo data only the first time (when the users table is empty)
php artisan tinker --execute='if (\App\Models\User::count() === 0) { Artisan::call("db:seed", ["--force" => true]); echo "Seeded\n"; }'

php artisan config:cache
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground
