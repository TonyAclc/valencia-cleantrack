#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
echo "Configuring Apache to listen on port ${PORT}..."
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/\${PORT}/${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Ensure clean config state before running migrations
php artisan config:clear || true
php artisan storage:link || true

# Run migrations (retry up to 4 times in case Neon PostgreSQL is waking from cold sleep)
echo "Running Laravel database migrations..."
MIGRATED=0
for i in 1 2 3 4; do
    if php artisan migrate --force; then
        MIGRATED=1
        break
    fi
    echo "Database waking up or retrying migration ($i/4)..."
    sleep 4
done

if [ "${MIGRATED}" = "1" ]; then
    # Auto-seed Valencia CleanTrack official 31 barangays, 6 trucks & demo accounts ONLY if empty
    BARANGAY_COUNT=$(php -r "
    require 'vendor/autoload.php';
    \$app = require 'bootstrap/app.php';
    \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo App\Models\Barangay::count();
    " 2>/dev/null || echo "0")

    if [ "${BARANGAY_COUNT}" = "0" ]; then
        echo "Empty database detected — seeding 31 Valencia Barangays, 31 Barangay Trucks & role accounts..."
        php artisan db:seed --force
    else
        echo "Database already initialized (${BARANGAY_COUNT} barangays found)."
        # Upgrade existing DB automatically to 31 Barangay Trucks, 65 Accounts & Barobo SLF Trips if needed
        NEEDS_FLEET_UPGRADE=$(php -r "
        require 'vendor/autoload.php';
        \$app = require 'bootstrap/app.php';
        \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        echo (App\Models\PurokSchedule::count() === 0 || App\Models\Truck::count() < 31 || App\Models\User::count() < 60 || App\Models\DisposalTrip::count() === 0) ? '1' : '0';
        " 2>/dev/null || echo "0")

        if [ "${NEEDS_FLEET_UPGRADE}" = "1" ]; then
            echo "Upgrading existing database to 31 Barangay Trucks, 65 Accounts & Barobo SLF Logs..."
            php artisan db:seed --class=BarangayFleetAndPurokSeeder --force
        fi
    fi
else
    echo "WARNING: Database migrations did not succeed — check DB_URL in Render Environment!"
fi

# Cache config, routes, and Blade views for fast production response times
php artisan config:cache
php artisan route:cache
php artisan view:cache

# CRITICAL: Ensure Apache (www-data) owns all generated cache, view & storage files
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
