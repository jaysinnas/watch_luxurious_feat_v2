FROM php:8.4-fpm

# Extensions PHP
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libicu-dev \
    && docker-php-ext-install pdo pdo_mysql intl zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copier composer.json en premier (cache optimisé)
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader --no-interaction

# Copier le reste du projet
COPY . .

# Créer var s'il n'existe pas + permissions + autoload
RUN mkdir -p var public \
    && composer dump-autoload --optimize \
    && chown -R www-data:www-data var public

ENV APP_ENV=dev

CMD ["php-fpm", "-F"]