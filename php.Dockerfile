FROM php:8-fpm-alpine
RUN apk add postgresql-dev && docker-php-ext-install pdo pdo_pgsql pgsql
