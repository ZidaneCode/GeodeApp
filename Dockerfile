FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    curl zip unzip git libicu-dev libxml2-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql intl mbstring xml \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /app
COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV APP_ENV=prod

RUN composer install --no-dev --optimize-autoloader --no-scripts
RUN php bin/console importmap:install
RUN php bin/console asset-map:compile
RUN php bin/console asset-map:compile
RUN php bin/console assets:install public --env=prod --no-debug
RUN php bin/console importmap:install --env=prod
RUN php bin/console asset-map:compile --env=prod

EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]