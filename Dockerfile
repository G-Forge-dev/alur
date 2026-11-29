# syntax=docker/dockerfile:1

FROM node:22-bookworm-slim AS node

FROM php:8.6-cli-bookworm AS assets

COPY --from=node /usr/local/ /usr/local/
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev unzip \
    && docker-php-ext-install mbstring fileinfo \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --no-scripts --optimize-autoloader

COPY package.json package-lock.json ./
RUN npm ci

COPY . .

RUN cp .env.example .env \
    && php artisan key:generate --force \
    && touch /tmp/wayfinder.sqlite \
    && sed -i 's|^DB_CONNECTION=.*|DB_CONNECTION=sqlite|' .env \
    && echo 'DB_DATABASE=/tmp/wayfinder.sqlite' >> .env \
    && php artisan package:discover --ansi \
    && php artisan migrate --force \
    && npm run build

FROM php:8.6-fpm-bookworm AS app

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libpq-dev nginx supervisor unzip \
    && docker-php-ext-install pdo_pgsql mbstring fileinfo \
    && rm -rf /var/lib/apt/lists/* \
    && rm -f /etc/nginx/sites-enabled/default

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .
COPY --from=assets /var/www/html/public/build ./public/build

COPY docker/nginx-site.conf /etc/nginx/conf.d/default.conf
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-overrides.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/start.sh /usr/local/bin/start.sh

RUN chmod +x /usr/local/bin/start.sh \
    && chown -R www-data:www-data storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    COMPOSER_ALLOW_SUPERUSER=1 \
    PORT=10000

EXPOSE 10000

CMD ["/usr/local/bin/start.sh"]
