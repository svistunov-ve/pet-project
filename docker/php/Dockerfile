FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    icu-dev \
    rabbitmq-c-dev \
    $PHPIZE_DEPS

RUN docker-php-ext-install \
    pdo_mysql \
    zip \
    gd \
    intl \
    opcache \
    pcntl

RUN pecl install amqp redis && \
    docker-php-ext-enable amqp redis

COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/backend

COPY backend/composer.json backend/composer.lock ./
RUN composer install --no-scripts --no-autoloader --no-dev --prefer-dist

COPY backend/ .
RUN composer dump-autoload --optimize

RUN chown -R www-data:www-data /var/www/backend/runtime /var/www/backend/web/assets 2>/dev/null || true

CMD ["php-fpm"]
