FROM php:8.3-fpm

# System deps
RUN apt-get update && apt-get install -y \
    git unzip zip curl libpq-dev libicu-dev libzip-dev libpng-dev librabbitmq-dev \
    && docker-php-ext-install intl pdo pdo_pgsql zip bcmath \
    && pecl install amqp \
    && docker-php-ext-enable amqp

# Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Node + npm
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Symfony CLI
RUN curl -sS https://get.symfony.com/cli/installer | bash \
    && mv /root/.symfony*/bin/symfony /usr/local/bin/symfony

WORKDIR /var/www/html

# Entrypoint
COPY entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]
