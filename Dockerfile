FROM composer:2 AS composer

FROM php:8.4-apache-trixie AS production

ARG APP_ENV=production
ARG APACHE_DOCUMENT_ROOT=/var/www/html/public
ARG COMPOSER_ALLOW_SUPERUSER=1
ARG COMPOSER_NO_DEV_PACKAGES=true
ARG PHP_MEMORY_LIMIT=128M

COPY ./deployment/docker/000-default.conf /etc/apache2/sites-available/000-default.conf

# Use the default production configuration
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

SHELL ["/bin/bash", "-o", "pipefail", "-c"]

RUN apt-get update && \
    apt-get install git unzip bc libzip-dev libpng-dev libxml2-dev libxslt1-dev nodejs mariadb-client libicu-dev --yes --no-install-recommends && \
    a2enmod rewrite headers && \
    docker-php-ext-install bcmath opcache pdo_mysql zip pcntl gd soap intl xsl && \
    curl -LO https://github.com/DataDog/dd-trace-php/releases/download/1.10.0/datadog-setup.php && \
    php datadog-setup.php --php-bin=all && \
    rm datadog-setup.php && \
    apt-get purge -y $PHPIZE_DEPS && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/* /var/cache/* && \
    echo "memory_limit=${PHP_MEMORY_LIMIT}" > /usr/local/etc/php/conf.d/docker-php-memory-limit.ini && \
    echo "upload_max_filesize=100M" > /usr/local/etc/php/conf.d/docker-php-upload-max-filesize.ini && \
    echo "post_max_size=100M" >> /usr/local/etc/php/conf.d/docker-php-upload-max-filesize.ini

COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY --chown=www-data:www-data composer.json composer.lock /var/www/html/

RUN --mount=type=secret,id=NOVA_USERNAME,env=NOVA_USERNAME,required=true \
    --mount=type=secret,id=NOVA_LICENSE_KEY,env=NOVA_LICENSE_KEY,required=true \
    composer config http-basic.nova.laravel.com ${NOVA_USERNAME} ${NOVA_LICENSE_KEY} && \
    if [ "$COMPOSER_NO_DEV_PACKAGES" == "false" ]; then \
    composer install --no-progress --prefer-dist --no-cache --no-autoloader; \
    else \
    composer install --no-dev --no-progress --prefer-dist --no-cache --no-autoloader; \
    fi

COPY --chown=www-data:www-data . /var/www/html
RUN composer dump-autoload --optimize

# Pre-built frontend assets (from CI artifact)
COPY --chown=www-data:www-data public/assets/css /var/www/html/public/assets/css
COPY --chown=www-data:www-data public/asset-finance-exchange /var/www/html/public/asset-finance-exchange
COPY --chown=www-data:www-data public/nodifi-portal /var/www/html/public/nodifi-portal
COPY --chown=www-data:www-data public/introducer-portal /var/www/html/public/introducer-portal
COPY --chown=www-data:www-data public/customer-portal /var/www/html/public/customer-portal
