FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    curl zip unzip git libicu-dev libxml2-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql intl mbstring xml \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /app
COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV APP_ENV=prod

RUN composer install --no-dev --optimize-autoloader --no-scripts --no-plugins && \
    composer dump-autoload --optimize
RUN php bin/console assets:install public --env=prod --no-debug
RUN composer require symfony/runtime --no-scripts --no-plugins

EXPOSE 8080

COPY start.sh /app/start.sh
RUN chmod +x /app/start.sh
CMD ["/bin/bash", "/app/start.sh"]
    