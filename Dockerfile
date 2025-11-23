FROM composer:2 AS composer
WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --prefer-dist --no-interaction --no-progress

FROM php:8.2-cli AS runtime
WORKDIR /app
COPY --from=composer /app/vendor ./vendor
COPY src ./src
COPY tests ./tests
COPY phpunit.xml .

CMD ["vendor/bin/phpunit"]
