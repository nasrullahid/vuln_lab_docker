
FROM php:8.1-apache
RUN apt-get update && apt-get install -y git unzip libzip-dev zip     && docker-php-ext-install mysqli pdo pdo_mysql     && a2enmod rewrite
COPY html/ /var/www/html/
WORKDIR /var/www/html
