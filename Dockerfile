FROM php:8.2-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

RUN apt update
RUN apt install libzip-dev --yes

RUN a2enmod rewrite headers

RUN docker-php-ext-install bcmath opcache pdo_mysql zip

COPY . /var/www/html
