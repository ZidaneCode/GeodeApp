FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    curl zip unzip git libicu-dev libxml2-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql intl mbstring xml \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /app
COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV APP_ENV=prod

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Install & build Symfony assets (PROD ONLY)
RUN php bin/console importmap:install --env=prod
RUN php bin/console asset-map:compile --env=prod

EXPOSE 8080

CMD ["sh", "-c", "php -S 0.0.0.0:$PORT -t public"]