# Stage 1: Build asset frontend (Vite + Tailwind + Alpine)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY resources ./resources
COPY public ./public
COPY vite.config.* ./
RUN npm run build

# Stage 2: PHP 8.3 + Apache
FROM php:8.3-apache

# Install dependensi sistem & ekstensi PHP untuk Laravel 13 + Filament 5 + PostgreSQL
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libicu-dev libzip-dev \
    libpng-dev libjpeg62-turbo-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo_pgsql intl zip gd bcmath exif \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Arahkan Apache DocumentRoot ke /public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project & install vendor PHP
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Copy hasil build Vite dari Stage 1
COPY --from=assets /app/public/build ./public/build

# Publish asset Filament & set permission
RUN php artisan package:discover --ansi || true \
    && php artisan filament:assets || true \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && chmod +x docker/entrypoint.sh

ENTRYPOINT ["docker/entrypoint.sh"]