# Build the React storefront and React admin dashboard.
FROM node:22-alpine AS frontend-build
WORKDIR /app
COPY frontend/package*.json ./
RUN npm ci
COPY frontend/ ./
ARG VITE_API_URL=
ENV VITE_API_URL=${VITE_API_URL}
RUN npm run build

# Run Laravel and serve the built React SPA from the same origin.
FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip curl libcurl4-openssl-dev ca-certificates libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring exif pcntl bcmath gd intl zip curl \
    && sed -ri 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -ri 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf \
    && a2enmod rewrite headers \
    && printf "upload_max_filesize=3M\npost_max_size=24M\nmax_file_uploads=20\nmemory_limit=256M\n" > /usr/local/etc/php/conf.d/app.ini \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY Backend/ ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's!/var/www/!/var/www/html/public!g' /etc/apache2/apache2.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && mkdir -p public/uploads/products storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache public/uploads

COPY --from=frontend-build /app/dist/index.html ./public/spa-index.html
COPY --from=frontend-build /app/dist/assets ./public/assets
COPY --from=frontend-build /app/dist/favicon.svg ./public/favicon.svg
COPY --from=frontend-build /app/dist/icons.svg ./public/icons.svg

COPY docker/entrypoint.sh /usr/local/bin/app-entrypoint
RUN chmod +x /usr/local/bin/app-entrypoint

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
ENV PORT=10000
EXPOSE 10000
ENTRYPOINT ["app-entrypoint"]
