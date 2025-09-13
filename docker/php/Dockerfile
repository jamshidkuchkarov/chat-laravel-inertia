# PHP 8.2 + Node.js 20
FROM php:8.2-fpm

# Zarur paketlar
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    gnupg \
    && docker-php-ext-install pdo pdo_pgsql zip mbstring exif pcntl bcmath gd

# Node.js
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Laravel installer global o'rnatish
RUN composer global require laravel/installer \
    && ln -s /root/.composer/vendor/bin/laravel /usr/local/bin/laravel

WORKDIR /var/www


EXPOSE 9000
