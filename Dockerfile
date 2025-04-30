FROM composer:2 AS composer

# This stage installs everything necessary to run the TypeScript transformer files
FROM php:8.4-cli AS php_types_build

ARG NOVA_USERNAME
ARG NOVA_LICENSE_KEY
ARG COMPOSER_ALLOW_SUPERUSER=1

COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY . /var/www/html
WORKDIR /var/www/html

SHELL ["/bin/bash", "-o", "pipefail", "-c"]
RUN apt-get update && \
    apt-get install git unzip libzip-dev libxml2-dev --yes --no-install-recommends && \
    docker-php-ext-install zip soap && \
    composer config http-basic.nova.laravel.com ${NOVA_USERNAME} ${NOVA_LICENSE_KEY} && \
    composer install --no-dev --no-progress --prefer-dist --ignore-platform-reqs && \
    php -d memory_limit=256M artisan app:generate-typescript && php artisan trail:generate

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
ARG VITE_PROD_NODIFI_OAUTH_DOMAIN
ARG VITE_PROD_NODIFI_OAUTH_CLIENT_ID
ARG VITE_PROD_NODIFI_API_URL
ARG VITE_STAGING_NODIFI_OAUTH_DOMAIN
ARG VITE_STAGING_NODIFI_OAUTH_CLIENT_ID
ARG VITE_STAGING_API_URL
ARG VITE_STAGING_MYCRM_NODIFI_OAUTH_DOMAIN
ARG VITE_STAGING_MYCRM_NODIFI_OAUTH_CLIENT_ID
ARG VITE_STAGING_MYCRM_API_URL
ARG VITE_STAGING_NODIFICRM_NODIFI_OAUTH_DOMAIN
ARG VITE_STAGING_NODIFICRM_NODIFI_OAUTH_CLIENT_ID
ARG VITE_STAGING_NODIFICRM_API_URL
ARG VITE_REVIEW_NODIFI_OAUTH_DOMAIN
ARG VITE_REVIEW_NODIFI_OAUTH_CLIENT_ID
ARG VITE_REVIEW_API_URL
ARG VITE_BUNDLE

ENV NODE_OPTIONS="--max-old-space-size=6096"

WORKDIR /app
COPY . /app

COPY --from=php_types_build /var/www/html/resources/apps/nodifi-inertia/src/Types/routes.d.ts /app/resources/apps/nodifi-inertia/src/Types/
COPY --from=php_types_build /var/www/html/resources/packages/nodifi-types/src/generated.d.ts /var/www/html/resources/packages/nodifi-types/src/enums.ts /app/resources/packages/nodifi-types/src/
COPY --from=php_types_build /var/www/html/resources/apps/nodifi-inertia/routes.json /app/resources/apps/nodifi-inertia/routes.json

RUN npm i -g bun@1.2.4

RUN echo "//npm.pkg.github.com/:_authToken=${NPM_TOKEN}" > ~/.npmrc && \
    bun install && \
    bun pdf && \
    bun build:prod && \
    bun build:staging && \
    bun build:staging-mycrm && \
    bun build:staging-nodificrm && \
    bun build:review && \
    bun --filter @nodifi/inertia widget:build

# This stage installs everything to run nodifi-data in production
# including puppeteer and PHP extensions.
FROM php:8.4-apache AS production

ARG APP_ENV=production
ARG NOVA_USERNAME
ARG NOVA_LICENSE_KEY
ARG APACHE_DOCUMENT_ROOT=/var/www/html/public
ARG COMPOSER_ALLOW_SUPERUSER=1
ARG COMPOSER_NO_DEV_PACKAGES=true
ARG PHP_MEMORY_LIMIT=128M

COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY --chown=www-data:www-data . /var/www/html
COPY ./deployment/docker/000-default.conf /etc/apache2/sites-available/000-default.conf

# Use the default production configuration
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

SHELL ["/bin/bash", "-o", "pipefail", "-c"]
RUN curl -sL https://deb.nodesource.com/setup_16.x | bash - && \
    apt-get update && \
    apt-get install git unzip bc xfonts-75dpi xfonts-base xfonts-utils xfonts-encodings libzip-dev libpng-dev libxml2-dev nodejs chromium mariadb-client --yes --no-install-recommends && \
    curl -sLO https://github.com/wkhtmltopdf/packaging/releases/download/0.12.6.1-3/wkhtmltox_0.12.6.1-3.bookworm_amd64.deb && \
    dpkg -i wkhtmltox_0.12.6.1-3.bookworm_amd64.deb && \
    rm wkhtmltox_0.12.6.1-3.bookworm_amd64.deb && \
    a2enmod rewrite headers && \
    docker-php-ext-install bcmath opcache pdo_mysql zip pcntl gd soap intl && \
    PUPPETEER_SKIP_CHROMIUM_DOWNLOAD=true npm install -g puppeteer@v21.11.0 && \
    curl -LO https://github.com/DataDog/dd-trace-php/releases/download/1.6.3/datadog-setup.php && \
    php datadog-setup.php --php-bin=all && \
    rm datadog-setup.php && \
    apt-get purge -y $PHPIZE_DEPS && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/* /var/cache/* && \
    echo "memory_limit=${PHP_MEMORY_LIMIT}" > /usr/local/etc/php/conf.d/docker-php-memory-limit.ini

RUN composer config http-basic.nova.laravel.com ${NOVA_USERNAME} ${NOVA_LICENSE_KEY} && \
    if [ "$COMPOSER_NO_DEV_PACKAGES" == "false" ]; then \
      composer install --no-progress --prefer-dist --optimize-autoloader --no-cache; \
    else \
      composer install --no-dev --no-progress --prefer-dist --optimize-autoloader --no-cache; \
    fi

COPY --chown=www-data:www-data --from=node_build /app/public/assets/css /var/www/html/public/assets/css
COPY --chown=www-data:www-data --from=node_build /app/resources/packages/nodifi-features/dist /var/www/html/nodifi-features/dist
COPY --chown=www-data:www-data --from=node_build /app/public/prod-nodifi-inertia /var/www/html/public/prod-nodifi-inertia
COPY --chown=www-data:www-data --from=node_build /app/public/staging-nodifi-inertia /var/www/html/public/staging-nodifi-inertia
COPY --chown=www-data:www-data --from=node_build /app/public/staging-mycrm-nodifi-inertia /var/www/html/public/staging-mycrm-nodifi-inertia
COPY --chown=www-data:www-data --from=node_build /app/public/staging-nodificrm-nodifi-inertia /var/www/html/public/staging-nodificrm-nodifi-inertia
COPY --chown=www-data:www-data --from=node_build /app/public/review-nodifi-inertia /var/www/html/public/review-nodifi-inertia
COPY --chown=www-data:www-data --from=node_build /app/public/widget /var/www/html/public/widget
