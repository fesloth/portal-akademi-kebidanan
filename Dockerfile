# image for deployment to Vercel (Container Runtime / Vercel Functions)
# Mengikuti panduan resmi Vercel:
# https://vercel.com/kb/guide/laravel-php-with-docker

# ---------------------------------------------------------------------------
# Tahap 1: build aset frontend (Vite + Tailwind CSS 4 + Alpine.js)
# ---------------------------------------------------------------------------
FROM node:24-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json .npmrc ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

# Hasil build ada di /app/public/build
RUN npm run build

# ---------------------------------------------------------------------------
# Tahap 2: base PHP (FrankenPHP + Caddy) dengan ekstensi yang dibutuhkan Laravel
# ---------------------------------------------------------------------------
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions \
        intl \
        zip \
        bcmath \
        pdo_pgsql \
        pgsql \
    && printf '%s\n' \
        'upload_max_filesize = 8M' \
        'post_max_size = 12M' \
        'memory_limit = 256M' \
        'expose_php = Off' \
        'opcache.enable = 1' \
        'opcache.validate_timestamps = 0' \
        > "$PHP_INI_DIR/conf.d/akbis.ini" \
    && php -m | grep -qi '^pdo_pgsql$' \
    && php -m | grep -qi '^pgsql$' \
    && php -m | grep -qi '^curl$' \
    && php -m | grep -qi '^mbstring$' \
    && php -m | grep -qi '^fileinfo$' \
    && php -m | grep -qi '^openssl$'

WORKDIR /app

# ---------------------------------------------------------------------------
# Tahap 3: dependensi Composer produksi + kode aplikasi
# ---------------------------------------------------------------------------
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

# Pastikan direktori runtime dapat ditulis oleh www-data.
RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative \
    && chown -R www-data:www-data storage bootstrap/cache

# ---------------------------------------------------------------------------
# Tahap 4: runtime final (hanya berisi aplikasi + public + Caddyfile)
# ---------------------------------------------------------------------------
FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

# Default non-rahasia. Nilai produksi (APP_KEY, DB, Supabase) diisi lewat
# Environment Variables Vercel saat container dijalankan, bukan dibaked ke image.
ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    DB_CONNECTION=pgsql \
    DB_SSLMODE=require \
    SESSION_DRIVER=database \
    SESSION_SECURE_COOKIE=true \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    FILESYSTEM_DISK=supabase \
    SUPABASE_BUCKET=akbis-images

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
