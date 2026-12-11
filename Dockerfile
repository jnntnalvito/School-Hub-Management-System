# syntax=docker/dockerfile:1

# ---------------------------------------------------------------
# Stage 1: build frontend assets (Vite + Tailwind -> public/build)
# Needed because the layout uses @vite('resources/css/app.css')
# ---------------------------------------------------------------
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build

# ---------------------------------------------------------------
# Stage 2: base image with FrankenPHP + PHP extensions
# ---------------------------------------------------------------
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip opcache pdo_mysql gd bcmath
# Using PostgreSQL? Replace pdo_mysql with pdo_pgsql above.

WORKDIR /app

# ---------------------------------------------------------------
# Stage 3: install PHP dependencies
# ---------------------------------------------------------------
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .
# TAMBAHKAN 3 BARIS INI UNTUK BUILD CSS/JS
RUN npm install
RUN npm run build

RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative \
    && php artisan event:cache \
    && php artisan view:cache
# Do NOT run `php artisan optimize` / `config:cache` here:
# env vars (APP_KEY, DB credentials) are only available at runtime on Vercel.

# ---------------------------------------------------------------
# Stage 4: final runtime image
# ---------------------------------------------------------------
FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --from=assets --chown=www-data:www-data /app/public/build /app/public/build
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    CACHE_STORE=array \
    SESSION_DRIVER=cookie \
    QUEUE_CONNECTION=sync \
    FILESYSTEM_DISK=local

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
