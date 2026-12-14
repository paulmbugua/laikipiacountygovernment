FROM composer:2.9 AS build

WORKDIR /build

RUN apk add --no-cache \
      freetype-dev \
      libjpeg-turbo-dev \
      libpng-dev \
      libwebp-dev \
      libxpm-dev \
    && docker-php-ext-configure gd \
      --with-freetype \
      --with-jpeg \
      --with-webp \
      --with-xpm \
    && docker-php-ext-install -j"$(nproc)" gd

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader

COPY . .
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --optimize-autoloader

FROM drupal:11-apache

RUN a2enmod rewrite headers expires

WORKDIR /var/www
COPY --from=build /build/web /var/www/html
COPY --from=build /build/vendor /var/www/vendor
COPY --from=build /build/composer.json /var/www/composer.json
COPY --from=build /build/composer.lock /var/www/composer.lock
COPY deploy/vps/settings.php /var/www/html/sites/default/settings.php

RUN mkdir -p \
      /var/www/html/sites/default/files \
      /var/www/private \
      /var/www/config/sync \
    && chown -R www-data:www-data \
      /var/www/html/sites/default \
      /var/www/private \
      /var/www/config

