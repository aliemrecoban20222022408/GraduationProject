#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

if [ -d /opt/catalog-media ]; then
    mkdir -p storage/app/public/products storage/app/public/categories
    if [ -d /opt/catalog-media/products ]; then
        cp -rn /opt/catalog-media/products/. storage/app/public/products/
    fi
    if [ -d /opt/catalog-media/categories ]; then
        cp -rn /opt/catalog-media/categories/. storage/app/public/categories/
    fi
fi

if [ -z "$APP_KEY" ]; then
    if [ -f storage/app/.docker_app_key ]; then
        APP_KEY="$(cat storage/app/.docker_app_key)"
    else
        APP_KEY="$(php artisan key:generate --show --no-interaction)"
        printf '%s' "$APP_KEY" > storage/app/.docker_app_key
    fi
    export APP_KEY
fi

echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT}..."
attempt=0
until php -r '
    $host = getenv("DB_HOST");
    $port = getenv("DB_PORT") ?: "3306";
    $database = getenv("DB_DATABASE");
    $username = getenv("DB_USERNAME");
    $password = getenv("DB_PASSWORD");
    new PDO("mysql:host={$host};port={$port};dbname={$database}", $username, $password);
'; do
    attempt=$((attempt + 1))
    if [ "$attempt" -ge 30 ]; then
        echo "MySQL did not become ready in time." >&2
        exit 1
    fi
    sleep 2
done

php artisan migrate --force --no-interaction

product_count="$(php -r '
    $pdo = new PDO(
        "mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: "3306").";dbname=".getenv("DB_DATABASE"),
        getenv("DB_USERNAME"),
        getenv("DB_PASSWORD")
    );
    echo $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
')"

if [ "$product_count" = "0" ] && [ -f /var/www/html/docker/mysql/catalog.sql ]; then
    echo "Importing catalog data..."
    MYSQL_PWD="$DB_PASSWORD" mysql \
        --host="$DB_HOST" \
        --port="$DB_PORT" \
        --user="$DB_USERNAME" \
        --default-character-set=utf8mb4 \
        "$DB_DATABASE" < /var/www/html/docker/mysql/catalog.sql
fi

if [ ! -e public/storage ]; then
    php artisan storage:link --no-interaction
fi

php artisan config:cache --no-interaction
php artisan view:cache --no-interaction

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
