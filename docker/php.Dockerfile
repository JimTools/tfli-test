FROM php:8.2-apache

# In production I should verify pie's hash.
RUN apt update \
    && apt install -y $PHPIZE_DEPS \
        libsqlite3-dev \
        libzip-dev \
    && curl -fL --output /tmp/pie.phar https://github.com/php/pie/releases/latest/download/pie.phar \
    && mv /tmp/pie.phar /usr/local/bin/pie \
    && chmod +x /usr/local/bin/pie

# Install ext: pdo_sqlite, zip(composer/pie), xdebug
RUN docker-php-ext-install -j $(nproc) pdo_sqlite  \
    zip \
    && pie install -n -j$(nproc) xdebug/xdebug

# PHP Config & Apache
# Should expade  Copy and replace 000-default.conf if more settings are changes.
COPY ./docker/default.conf /etc/apache2/sites-available/000-default.conf
RUN mv /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini \
    && a2enmod rewrite

COPY --from=composer:latest /usr/bin/composer /usr/local/bin
COPY . /var/www/html

RUN composer install -n
