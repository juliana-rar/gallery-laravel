# Image for the Laravel "gallery-laravel" app (PHP 8.3 FPM + composer).
# The FPM image also ships the PHP CLI, so `php artisan serve` works in dev.
FROM php:8.3-fpm

# System libraries needed to build the PHP extensions below.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libpq-dev libonig-dev libzip-dev libpng-dev \
    && docker-php-ext-install pdo pdo_pgsql mbstring bcmath zip gd \
    && rm -rf /var/lib/apt/lists/*

# Composer (copied from the official composer image).
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Dev bind-mounts the source and runs `composer install` at startup (compose.yaml).
# Prod bakes/install via compose.prod.yaml command. Default SAPI is php-fpm.
EXPOSE 8000 9000

CMD ["php-fpm"]
