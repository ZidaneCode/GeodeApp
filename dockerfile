FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    curl zip unzip git libicu-dev libxml2-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql intl mbstring xml \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /app
COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV APP_ENV=prod

RUN composer install --no-dev --optimize-autoloader --no-scripts --no-plugins

RUN php bin/console cache:warmup --env=prod

EXPOSE 8080

CMD php bin/console doctrine:migrations:migrate --no-interaction --env=prod && \
    php -S 0.0.0.0:$PORT -t public