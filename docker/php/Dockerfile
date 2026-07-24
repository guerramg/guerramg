# Use PHP 8.3 by default. Override PHP_BASE_IMAGE to reuse a local template image.
# Example: docker compose build --build-arg PHP_BASE_IMAGE=minha-imagem-php-template:latest
ARG PHP_BASE_IMAGE=php:8.3-apache
FROM ${PHP_BASE_IMAGE}

ARG APP_ENV=production
ENV APP_ENV=${APP_ENV} \
    APACHE_DOCUMENT_ROOT=/var/www/html/public

WORKDIR /var/www/html

# Install common PHP extensions when the base image is the official Debian-based PHP image.
# Template images that already include extensions can ignore this by overriding the command successfully.
RUN if command -v docker-php-ext-install >/dev/null 2>&1; then \
      apt-get update \
      && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libonig-dev libxml2-dev \
      && docker-php-ext-configure gd --with-freetype --with-jpeg \
      && docker-php-ext-install -j"$(nproc)" pdo_mysql mysqli mbstring zip gd opcache \
      && a2enmod rewrite headers \
      && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
      && apt-get clean \
      && rm -rf /var/lib/apt/lists/*; \
    fi

COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-app.ini
COPY . /var/www/html

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
  CMD php -r "exit(@file_get_contents('http://127.0.0.1/health.php') === 'ok' ? 0 : 1);"
