FROM php:8.4-cli-alpine3.23

RUN apk add --no-cache \
        libzip-dev \
        git \
        openssl-dev && \
    docker-php-ext-install -j$(nproc) \
        zip

COPY --from=composer/composer:2-bin /composer /usr/bin/composer

ENV PATH=/var/app/bin:/var/app/vendor/bin:$PATH

WORKDIR /var/app
