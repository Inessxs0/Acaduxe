FROM composer:2 AS composer_deps

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader

FROM node:20-alpine AS frontend_builder

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci

COPY resources ./resources
COPY public ./public
COPY vite.config.js postcss.config.js tailwind.config.js ./

RUN npm run build

FROM php:8.2-fpm-alpine

WORKDIR /var/www/html

RUN apk add --no-cache \
    bash \
    icu-dev \
    libpq-dev \
    libzip-dev \
    nginx \
    oniguruma-dev \
    unzip \
    zip \
    && docker-php-ext-install \
    bcmath \
    intl \
    opcache \
    pdo_pgsql \
    pgsql \
    zip \
    && rm -rf /var/cache/apk/*

COPY --from=composer_deps /app/vendor ./vendor

COPY . .

COPY --from=frontend_builder /app/public/build ./public/build

COPY deploy/render/nginx.conf.template /etc/nginx/templates/default.conf.template
COPY deploy/render/start-container.sh /usr/local/bin/start-container

RUN chmod +x /usr/local/bin/start-container \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data /var/www/html storage bootstrap/cache

EXPOSE 10000

CMD ["start-container"]
