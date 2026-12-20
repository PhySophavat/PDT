# Stage 1: Build frontend assets with Node 22
FROM node:22-alpine AS builder
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm install
COPY . .
RUN npm run build

# Stage 2: PHP 8.2 runtime with Laravel
FROM php:8.2-fpm-alpine
WORKDIR /var/www/html

# Install system dependencies and PHP extensions
RUN apk add --no-cache \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libxml2-dev \
    oniguruma-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application files
COPY . .

# Copy built frontend assets from builder stage
COPY --from=builder /app/public/build ./public/build

# Install PHP dependencies
RUN composer install --no-interaction --prefer-dist --no-dev

# Cache Laravel config, routes, and views for production
RUN php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache

# Ensure storage directories are writable
RUN chmod -R 777 storage bootstrap/cache

# Expose port for Vercel container runtime
EXPOSE ${PORT:-8080}

# Serve Laravel via PHP built-in server (Vercel container compatibility)
CMD php -S 0.0.0.0:${PORT:-8080} -t public
