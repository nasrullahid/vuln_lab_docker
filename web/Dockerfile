
FROM php:8.1-apache
RUN apt-get update && apt-get install -y git unzip libzip-dev zip     && docker-php-ext-install mysqli pdo pdo_mysql     && a2enmod rewrite
RUN mkdir -p /var/log/apache2 && ln -sf /proc/self/fd/1 /var/log/apache2/access.log && ln -sf /proc/self/fd/2 /var/log/apache2/error.log
COPY html/ /var/www/html/
WORKDIR /var/www/html
