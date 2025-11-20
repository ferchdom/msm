FROM php:8.3-fpm-alpine

ENV PYTHONWARNINGS=ignore

RUN apk add --no-cache \
    nginx \
    supervisor \
    bash \
    libxml2-dev \
    mysql-client \
    icu-dev \
    && docker-php-ext-install \
    pdo_mysql \
    mysqli \
    dom \
    simplexml \
    opcache \
    intl

RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && pecl install apcu ds \
    && docker-php-ext-enable ds \
    && apk del .build-deps

COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
COPY docker/php/apcu.ini /usr/local/etc/php/conf.d/apcu.ini

COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf

COPY docker/php/php-fpm/www.conf /etc/php/8.3/fpm/pool.d/www.conf

COPY docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

RUN mkdir -p /var/log/supervisor

RUN chown -R www-data:www-data /var/www/html/var \
    && chmod -R 775 /var/www/html/var

RUN php bin/console cache:clear --env=prod --no-debug \
    && php bin/console cache:warmup --env=prod --no-debug

EXPOSE 8000

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
