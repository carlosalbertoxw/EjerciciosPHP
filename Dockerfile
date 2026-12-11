# Imagen de PHP para los ejercicios: agrega la extensión GD (necesaria para
# 06_libreria_GD/), mbstring (la imagen oficial no la incluye desde PHP 8.6) y
# Composer (para instalar PHPUnit y correr las pruebas).
FROM php:8.6.0-cli-alpine3.23

# Las librerías sin "-dev" se quedan porque las extensiones las usan al ejecutarse.
# Las "-dev" solo hacen falta para compilarlas, así que se eliminan al terminar.
RUN apk add --no-cache freetype libjpeg-turbo libpng oniguruma unzip \
    && apk add --no-cache --virtual .dependencias-extensiones freetype-dev libjpeg-turbo-dev libpng-dev oniguruma-dev \
    && docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install gd mbstring \
    && apk del .dependencias-extensiones

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /app
