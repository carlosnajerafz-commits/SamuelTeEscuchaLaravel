# ============================================================
#  Samuel Te Escucha — imagen de producción (Laravel 13 / PHP 8.3)
# ============================================================

FROM php:8.4-apache

# --- Extensiones de PHP que necesita Laravel con PostgreSQL ---
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpq-dev libzip-dev libicu-dev unzip git \
    && docker-php-ext-install pdo pdo_pgsql pgsql zip intl opcache \
    && rm -rf /var/lib/apt/lists/*

# --- Apache sirve public/, no la raíz del proyecto ---
RUN a2enmod rewrite headers
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
        /etc/apache2/sites-available/000-default.conf \
        /etc/apache2/apache2.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

# --- Configuración de PHP para producción ---
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'upload_max_filesize=12M\npost_max_size=14M\nmemory_limit=256M\nexpose_php=Off\n' \
        > "$PHP_INI_DIR/conf.d/samuel.ini"

# --- Composer ---
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Primero las dependencias, para aprovechar la caché de capas
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Después el código
COPY . .
RUN composer dump-autoload --optimize --no-dev

# --- Permisos: Apache corre como www-data y escribe en storage ---
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# --- Carpeta privada para INE y evidencias, fuera de public/ ---
RUN mkdir -p storage/app/private/uploads \
    && chown -R www-data:www-data storage/app/private

EXPOSE 80
