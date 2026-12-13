#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
echo "Configuring Apache to listen on port ${PORT}..."
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/\${PORT}/${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Create storage symlink if missing
php artisan storage:link || true

# Run migrations (retry up to 3 times in case Neon PostgreSQL is waking from cold sleep)
echo "Running Laravel database migrations..."
for i in 1 2 3; do
    if php artisan migrate --force; then
        break
    fi
    echo "Database waking up, retrying migration ($i/3)..."
    sleep 3
done

# Auto-seed Valencia CleanTrack official 31 barangays, 6 trucks & demo accounts ONLY if empty
BARANGAY_COUNT=$(php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo App\Models\Barangay::count();
" 2>/dev/null || echo "0")

if [ "${BARANGAY_COUNT}" = "0" ]; then
    echo "Empty database detected — seeding 31 Valencia Barangays, 6 Compactors & role accounts..."
    php artisan db:seed --force
else
    echo "Database already initialized (${BARANGAY_COUNT} barangays found) — skipping seed."
fi

# Cache config, routes, and Blade views for fast production response times
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
