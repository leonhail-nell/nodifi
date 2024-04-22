FROM composer:2 as composer
FROM php:8.2-apache as local

ARG NOVA_USERNAME
ARG NOVA_LICENSE_KEY
ARG NPM_TOKEN
ARG APACHE_DOCUMENT_ROOT=/var/www/html/public
ARG COMPOSER_ALLOW_SUPERUSER=1

COPY --from=composer /usr/bin/composer /usr/bin/composer

SHELL ["/bin/bash", "-o", "pipefail", "-c"]
RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf && \
    curl -sL https://deb.nodesource.com/setup_16.x | bash - && \
    curl https://dl-ssl.google.com/linux/linux_signing_key.pub | gpg --dearmor > /etc/apt/trusted.gpg.d/google-archive.gpg && \
    sh -c 'echo "deb [arch=amd64] http://dl.google.com/linux/chrome/deb/ stable main" >> /etc/apt/sources.list.d/google.list' && \
    apt-get update && \
    apt-get install git unzip bc libzip-dev libpng-dev libxml2-dev wkhtmltopdf nodejs google-chrome-stable --yes --no-install-recommends && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/* && \
    a2enmod rewrite headers && \
    docker-php-ext-install bcmath opcache pdo_mysql zip pcntl gd soap intl && \
    npm install -g puppeteer@v21.11.0

COPY --chown=www-data:www-data . /var/www/html

RUN composer config http-basic.nova.laravel.com ${NOVA_USERNAME} ${NOVA_LICENSE_KEY} && \
    composer install --no-progress --prefer-dist --optimize-autoloader && \
    php -d memory_limit=256M artisan app:generate-typescript && php artisan trail:generate

FROM node:18 as node

ARG VITE_APP_VERSION
ARG VITE_WIDGET_NAME
ARG VITE_WIDGET_DATA_URL

ENV NODE_OPTIONS="--max-old-space-size=6096"

WORKDIR /app

COPY . /app

COPY --from=local /var/www/html/resources/js/Types/generated.d.ts /app/resources/js/Types/generated.d.ts
COPY --from=local /var/www/html/resources/js/Types/enums.ts /app/resources/js/Types/enums.ts
COPY --from=local /var/www/html/nodifi-react/src/types/generated.d.ts /app/nodifi-react/src/types/generated.d.ts
COPY --from=local /var/www/html/nodifi-react/src/types/enums.ts /app/nodifi-react/src/types/enums.ts
COPY --from=local /var/www/html/resources/js/routes.json /app/resources/js/routes.json
COPY --from=local /var/www/html/resources/js/Types/routes.d.ts /app/resources/js/Types/routes.d.ts

RUN echo "//npm.pkg.github.com/:_authToken=${NPM_TOKEN}" > ~/.npmrc && \
    yarn && \
    yarn pdf && \
    yarn workspace nodifi-react build && \
    yarn workspace nodifi-react build-federation && \
    yarn workspace nodifi-react build-storybook && \
    yarn workspace nodifi-react build-files && \
    yarn workspace nodifi-inertia widget:build && \
    yarn workspace nodifi-inertia build && \
    yarn cache clean

FROM local as production

COPY --chown=www-data:www-data --from=node /app/public/assets/css /var/www/html/public/assets/css
COPY --chown=www-data:www-data --from=node /app/nodifi-react/build /var/www/html/nodifi-react/build
COPY --chown=www-data:www-data --from=node /app/nodifi-react/modules /var/www/html/public/nodifi-react
COPY --chown=www-data:www-data --from=node /app/nodifi-react/storybook-static /var/www/html/public/storybook
COPY --chown=www-data:www-data --from=node /app/public/widget /var/www/html/public/widget
COPY --chown=www-data:www-data --from=node /app/public/build /var/www/html/public/build
