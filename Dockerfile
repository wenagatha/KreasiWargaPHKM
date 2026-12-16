
# Tahap 1: Build frontend menggunakan Vite
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build


# Tahap 2: Menjalankan Laravel dengan PHP 8.3 dan Nginx
FROM serversideup/php:8.3-fpm-nginx

USER root

# Ekstensi PHP tambahan yang diperlukan aplikasi
RUN install-php-extensions intl gd exif bcmath

USER www-data

WORKDIR /var/www/html

# Salin source code Laravel
COPY --chown=www-data:www-data . .

# Salin hasil build Vite
COPY --chown=www-data:www-data --from=frontend /app/public/build ./public/build

# Siapkan folder yang dibutuhkan Laravel
RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Pasang dependensi PHP untuk production
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Konfigurasi server
ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr
ENV NGINX_HTTP_PORT=10000
ENV NGINX_WEBROOT=/var/www/html/public
ENV PHP_OPCACHE_ENABLE=1

EXPOSE 10000