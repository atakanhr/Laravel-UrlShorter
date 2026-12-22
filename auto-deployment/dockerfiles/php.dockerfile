FROM php:8.4-fpm-alpine

ARG UID=1000
ARG GID=1000

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN docker-php-ext-install pdo_mysql

# macOS' staff group (gid 20) clashes with Alpine's unused dialout group.
RUN delgroup dialout \
    && addgroup -g ${GID} -S laravel \
    && adduser -G laravel -S -D -s /bin/sh -u ${UID} laravel \
    && sed -i "s/^user = www-data/user = laravel/; s/^group = www-data/group = laravel/" /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www/html

USER laravel
