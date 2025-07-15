FROM composer:2 AS composer

# This stage installs everything necessary to run the TypeScript transformer files
FROM php:8.4-cli AS php_types_build

ARG NOVA_USERNAME
ARG NOVA_LICENSE_KEY
ARG COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/html

SHELL ["/bin/bash", "-o", "pipefail", "-c"]

RUN apt-get update && \
    apt-get install git unzip libzip-dev libxml2-dev libxslt1-dev --yes --no-install-recommends && \
    docker-php-ext-install zip soap xsl

COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock /var/www/html/

RUN composer config http-basic.nova.laravel.com ${NOVA_USERNAME} ${NOVA_LICENSE_KEY} && \
    composer install --no-dev --no-progress --prefer-dist --ignore-platform-reqs --no-autoloader

COPY . /var/www/html

RUN composer dump-autoload --optimize && php -d memory_limit=256M artisan app:generate-typescript && php artisan trail:generate

# This stage installs and builds all the Javascript code after
# copying the previously generated type files.
FROM node:22 AS node_build

ARG NPM_TOKEN
ARG VITE_S3_URL
ARG VITE_APP_VERSION
ARG VITE_WIDGET_NAME
ARG VITE_WIDGET_DATA_URL
ARG VITE_DATADOG_ENV=prod
ARG VITE_DATADOG_PROXY_URL
ARG VITE_BUNDLE

ENV NODE_OPTIONS="--max-old-space-size=6096"

COPY package.json bun.lock /app/
COPY resources/apps/asset-finance-exchange/package.json /app/resources/apps/asset-finance-exchange/
COPY resources/apps/introducer-portal/package.json /app/resources/apps/introducer-portal/
COPY resources/apps/nodifi-inertia/package.json /app/resources/apps/nodifi-inertia/
COPY resources/apps/nodifi-portal/package.json /app/resources/apps/nodifi-portal/
COPY resources/packages/nodifi-auth/package.json /app/resources/packages/nodifi-auth/
COPY resources/packages/nodifi-client-api/package.json /app/resources/packages/nodifi-client-api/
COPY resources/packages/nodifi-datadog/package.json /app/resources/packages/nodifi-datadog/
COPY resources/packages/nodifi-eslint/package.json /app/resources/packages/nodifi-eslint/
COPY resources/packages/nodifi-features/package.json /app/resources/packages/nodifi-features/
COPY resources/packages/nodifi-i18n/package.json /app/resources/packages/nodifi-i18n/
COPY resources/packages/nodifi-tsconfig/package.json /app/resources/packages/nodifi-tsconfig/
COPY resources/packages/nodifi-types/package.json /app/resources/packages/nodifi-types/
COPY resources/packages/nodifi-ui/package.json /app/resources/packages/nodifi-ui/
COPY resources/packages/nodifi-utils/package.json /app/resources/packages/nodifi-utils/
COPY --from=php_types_build /var/www/html/resources/apps/nodifi-inertia/src/Types/routes.d.ts /app/resources/apps/nodifi-inertia/src/Types/
COPY --from=php_types_build /var/www/html/resources/packages/nodifi-types/src/generated.d.ts /var/www/html/resources/packages/nodifi-types/src/enums.ts /app/resources/packages/nodifi-types/src/
COPY --from=php_types_build /var/www/html/resources/apps/nodifi-inertia/routes.json /app/resources/apps/nodifi-inertia/routes.json

WORKDIR /app

RUN npm i -g bun@1.2.4 && \
    echo "//npm.pkg.github.com/:_authToken=${NPM_TOKEN}" > ~/.npmrc && \
    bun install

COPY . /app

RUN bun pdf && \
    bun run build && \
    bun --filter @nodifi/inertia widget:build

# This stage installs everything to run nodifi-data in production
# including PHP extensions.
FROM php:8.4-apache AS production

ARG APP_ENV=production
ARG NOVA_USERNAME
ARG NOVA_LICENSE_KEY
ARG APACHE_DOCUMENT_ROOT=/var/www/html/public
ARG COMPOSER_ALLOW_SUPERUSER=1
ARG COMPOSER_NO_DEV_PACKAGES=true
ARG PHP_MEMORY_LIMIT=128M

COPY ./deployment/docker/000-default.conf /etc/apache2/sites-available/000-default.conf

# Use the default production configuration
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

SHELL ["/bin/bash", "-o", "pipefail", "-c"]

RUN apt-get update && \
    apt-get install git unzip bc fontconfig libjpeg62-turbo libx11-dev libxext-dev libxrender-dev xfonts-75dpi xfonts-base xfonts-utils xfonts-encodings libzip-dev libpng-dev libxml2-dev libxslt1-dev nodejs mariadb-client --yes --no-install-recommends && \
    curl -sLO https://github.com/wkhtmltopdf/packaging/releases/download/0.12.6.1-3/wkhtmltox_0.12.6.1-3.bookworm_amd64.deb && \
    dpkg -i wkhtmltox_0.12.6.1-3.bookworm_amd64.deb && \
    rm wkhtmltox_0.12.6.1-3.bookworm_amd64.deb && \
    a2enmod rewrite headers && \
    docker-php-ext-install bcmath opcache pdo_mysql zip pcntl gd soap intl xsl && \
    curl -LO https://github.com/DataDog/dd-trace-php/releases/download/1.10.0/datadog-setup.php && \
    php datadog-setup.php --php-bin=all && \
    rm datadog-setup.php && \
    apt-get purge -y $PHPIZE_DEPS && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/* /var/cache/* && \
    echo "memory_limit=${PHP_MEMORY_LIMIT}" > /usr/local/etc/php/conf.d/docker-php-memory-limit.ini && \
    echo "upload_max_filesize=25M" > /usr/local/etc/php/conf.d/docker-php-upload-max-filesize.ini && \
    echo "post_max_size=25M" >> /usr/local/etc/php/conf.d/docker-php-upload-max-filesize.ini

COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY --chown=www-data:www-data composer.json composer.lock /var/www/html/

RUN composer config http-basic.nova.laravel.com ${NOVA_USERNAME} ${NOVA_LICENSE_KEY} && \
    if [ "$COMPOSER_NO_DEV_PACKAGES" == "false" ]; then \
    composer install --no-progress --prefer-dist --no-cache --no-autoloader; \
    else \
    composer install --no-dev --no-progress --prefer-dist --no-cache --no-autoloader; \
    fi

COPY --chown=www-data:www-data . /var/www/html
RUN composer dump-autoload --optimize

COPY --chown=www-data:www-data --from=node_build /app/public/assets/css /var/www/html/public/assets/css
COPY --chown=www-data:www-data --from=node_build /app/resources/packages/nodifi-features/dist /var/www/html/nodifi-features/dist
COPY --chown=www-data:www-data --from=node_build /app/public/nodifi-inertia /var/www/html/public/nodifi-inertia
COPY --chown=www-data:www-data --from=node_build /app/public/asset-finance-exchange /var/www/html/public/asset-finance-exchange
COPY --chown=www-data:www-data --from=node_build /app/public/nodifi-portal /var/www/html/public/nodifi-portal
COPY --chown=www-data:www-data --from=node_build /app/public/introducer-portal /var/www/html/public/introducer-portal
COPY --chown=www-data:www-data --from=node_build /app/public/customer-portal /var/www/html/public/customer-portal
COPY --chown=www-data:www-data --from=node_build /app/public/widget /var/www/html/public/widget
