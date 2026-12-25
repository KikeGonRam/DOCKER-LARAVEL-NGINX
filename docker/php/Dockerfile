# Imagen PHP-FPM para la aplicación Laravel.
# El código se monta como volumen desde docker-compose.yml, por eso no se copia aquí.
FROM php:8.6-fpm

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpng-dev libjpeg-dev libfreetype6-dev zip git unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Composer viene de la imagen oficial, así no hace falta versionar composer.phar.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

CMD ["php-fpm"]
