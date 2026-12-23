#!/bin/sh
set -e

# 1. Ensure storage directories exist and are writable
rm -f /var/www/html/bootstrap/cache/*.php
mkdir -p /var/www/html/storage/framework/cache/data
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/logs
mkdir -p /var/www/html/storage/app/public
mkdir -p /var/www/html/bootstrap/cache
mkdir -p /tmp/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /tmp/bootstrap/cache
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /tmp/bootstrap/cache

# 2. Run Laravel artisan cache commands at runtime (needs .env from Vercel env vars)
if [ -f /var/www/html/artisan ]; then
    php /var/www/html/artisan package:discover --ansi 2>/dev/null || true
    php /var/www/html/artisan config:cache --no-interaction 2>/dev/null || true
    php /var/www/html/artisan route:cache --no-interaction 2>/dev/null || true
    php /var/www/html/artisan view:cache --no-interaction 2>/dev/null || true
    php /var/www/html/artisan migrate --force --no-interaction 2>/dev/null || true
    php /var/www/html/artisan storage:link --no-interaction 2>/dev/null || true
fi

# 3. Copy TLS CA certificate to a system-trusted location if present
if [ -f /var/www/html/storage/certs/ca.pem ]; then
    cp /var/www/html/storage/certs/ca.pem /usr/local/share/ca-certificates/ca.pem
    update-ca-certificates 2>/dev/null || true
fi

# 4. Substitute $PORT in Nginx config (Vercel Container Runtime provides $PORT)
export PORT=${PORT:-80}
envsubst '${PORT}' < /etc/nginx/http.d/default.conf > /tmp/nginx.conf
cp /tmp/nginx.conf /etc/nginx/http.d/default.conf

# 5. Validate Nginx configuration
nginx -t

# 6. Start PHP-FPM in background
php-fpm -D

# 7. Start Nginx in foreground (Vercel Container Runtime expects the main process to stay alive)
exec nginx -g 'daemon off;'
