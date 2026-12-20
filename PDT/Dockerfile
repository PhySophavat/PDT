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

# Install PHP dependencies (production only, no .env needed for install)
RUN composer install --no-interaction --prefer-dist --no-dev

# Ensure storage directories are writable
RUN chmod -R 777 storage bootstrap/cache

# Expose port for Vercel Container Runtime (literal number required)
EXPOSE 8080

# Health check for Vercel Container Runtime
HEALTHCHECK --interval=30s --timeout=3s --start-period=10s --retries=3 \
  CMD wget --no-verbose --tries=1 --spider http://localhost:8080/ || exit 1

# Serve Laravel via PHP built-in server
# $PORT is provided by Vercel Container Runtime at container start
CMD php -S 0.0.0.0:$PORT -t public
