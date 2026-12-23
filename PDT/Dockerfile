# =============================================================================
# Stage 1: Build frontend assets with Node 22
# =============================================================================
FROM node:22-alpine AS builder
WORKDIR /app

# Install npm dependencies
COPY package.json package-lock.json ./
RUN npm install

# Copy source and build Vite assets
COPY . .
RUN npm run build

# =============================================================================
# Stage 2: PHP 8.2 + Nginx production runtime
# =============================================================================
FROM php:8.2-fpm-alpine
WORKDIR /var/www/html

# Install system packages: Nginx, gettext (for envsubst), CA certs, PHP extensions
RUN apk add --no-cache \
    nginx \
    gettext \
    ca-certificates \
    git \
    curl \
    zip \
    unzip \
    freetype \
    libjpeg-turbo \
    libpng \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libxml2-dev \
    oniguruma-dev \
    libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && php -m | grep -qi '^gd$' \
    && php --ri gd \
    && php -r "var_dump(extension_loaded('gd'));" \
    && php -m | grep -qi '^zip$' \
    && php --ri zip \
    && php -r 'var_dump(extension_loaded("zip"));' \
    && rm -rf /var/cache/apk/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application source (excluding .env, vendor, node_modules per .dockerignore)
COPY . .

# Copy built frontend assets from builder stage
COPY --from=builder /app/public/build ./public/build

# Copy production server configs
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/www.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Copy TLS CA certificate into image for TiDB SSL verification
COPY storage/certs/ca.pem /etc/ssl/certs/sala-portal-ca.pem

# Install PHP dependencies (production only)
RUN composer install --no-interaction --prefer-dist --no-dev --no-scripts \
    && composer check-platform-reqs --no-dev \
    && rm -rf /root/.composer/cache \
    && rm -f bootstrap/cache/*.php

# Ensure storage directories exist and are writable
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Expose port 80 (Vercel Container Runtime default; $PORT env var overrides at runtime)
EXPOSE 80

# Health check for Vercel Container Runtime
HEALTHCHECK --interval=30s --timeout=3s --start-period=15s --retries=3 \
  CMD wget --no-verbose --tries=1 --spider http://localhost:80/ || exit 1

# Entrypoint: runs artisan cache commands, substitutes $PORT in nginx config,
# starts PHP-FPM + Nginx (production-grade, not PHP built-in server)
ENTRYPOINT ["entrypoint.sh"]
