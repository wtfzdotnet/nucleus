FROM php:8.5-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libsodium-dev \
    libicu-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install zip sodium intl \
    && pecl install pcov \
    && docker-php-ext-enable pcov

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
