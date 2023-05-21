# syntax = docker/dockerfile:1.0-experimental

FROM node:18 as node
WORKDIR /app
COPY . /app
RUN --mount=type=secret,id=npm_key xargs < /run/secrets/npm_key npm set "//npm.pkg.github.com//:_authToken"
RUN npm install
RUN npm run build

FROM composer as composer
ARG NOVA_LICENSE_KEY
ENV NOVA_LICENSE_KEY ${NOVA_LICENSE_KEY}
ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /app
COPY . /app
RUN apk add libzip-dev git
RUN docker-php-ext-install pdo pdo_mysql bcmath zip
RUN --mount=type=secret,id=nova_license_key composer global config http-basic.nova.laravel.com sam.greenwood@nodifi.com.au $(/run/secrets/nova_license_key)
RUN composer install --optimize-autoloader --no-dev

FROM phpswoole/swoole:5.0-php8.1-alpine
ENV DISABLE_DEFAULT_SERVER=1

COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/supervisor/octane.conf /etc/supervisor/conf.d/octane.conf
COPY docker/supervisor/nginx.conf /etc/supervisor/conf.d/nginx.conf
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/entrypoint.sh /entrypoint
RUN chmod +x /entrypoint
RUN mkdir -p /var/log/supervisor

RUN apk add nginx supervisor libzip-dev
RUN docker-php-ext-install pdo pdo_mysql bcmath zip

COPY . /var/www
COPY --from=composer /app/vendor /var/www/vendor
COPY --from=node /app/public /var/www/public

EXPOSE 80

ENTRYPOINT ["/entrypoint"]
