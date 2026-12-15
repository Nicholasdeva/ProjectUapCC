#!/bin/sh
set -e

cd /var/www/html

# Ensure writable storage and cache directories exist
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

# Ensure .env exists inside the container
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Generate APP_KEY if not provided via environment or .env
if [ -z "${APP_KEY:-}" ]; then
    CURRENT_KEY=$(grep -E '^APP_KEY=' .env 2>/dev/null | cut -d '=' -f2- || true)
    if [ -z "$CURRENT_KEY" ]; then
        php artisan key:generate --force --no-interaction
    fi
fi

# Wait for MySQL when DB_CONNECTION=mysql
if [ "${DB_CONNECTION:-}" = "mysql" ]; then
    echo "Menunggu koneksi database MySQL di ${DB_HOST:-db}:${DB_PORT:-3306}..."
    MAX_TRIES=30
    COUNT=0
    until php -r '
        $host = getenv("DB_HOST") ?: "db";
        $port = (int) (getenv("DB_PORT") ?: 3306);
        $db   = getenv("DB_DATABASE") ?: "laravel";
        $user = getenv("DB_USERNAME") ?: "root";
        $pass = getenv("DB_PASSWORD") ?: "";
        try {
            new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass, [PDO::ATTR_TIMEOUT => 2]);
            exit(0);
        } catch (Throwable $e) {
            exit(1);
        }
    '; do
        COUNT=$((COUNT + 1))
        if [ "$COUNT" -ge "$MAX_TRIES" ]; then
            echo "Gagal terhubung ke MySQL setelah ${MAX_TRIES} percobaan."
            exit 1
        fi
        sleep 2
    done
    echo "Database MySQL siap."
fi

# Create storage symlink if not present
if [ ! -L public/storage ]; then
    php artisan storage:link --no-interaction || true
fi

# Run migrations automatically
php artisan migrate --force --no-interaction

# Run seeder automatically if enabled (DatabaseSeeder is idempotent)
if [ "${RUN_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --force --no-interaction
fi

exec "$@"
