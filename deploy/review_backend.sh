#!/bin/bash

set -e

. deploy/common.sh

# We need to install dev assets, but Forge provisions sites without them by default
composer install --no-interaction --prefer-dist --optimize-autoloader

echo "Copying common files..."
cp $common/box_private_key.pem ./box_private_key.pem
cp $common/westpac_api_cert.pem ./storage/westpac_api_cert.pem

echo "Creating Telescope database (SQLite)..."
touch database/telescope.sqlite

env_target="${ENV_TARGET:=./.env.op}"

# The following will have been set as part of the forge-previewer provisioning
# We want to preserve these values when we swap out our review .env config.

# Existing app key
app_url=$(awk '/^APP_URL=/{print $1}' "./.env" | cut -d "=" -f2)
app_key=$(awk '/^APP_KEY=/{print $1}' "./.env" | cut -d "=" -f2)

# Existing database
db_database=$(awk '/^DB_DATABASE=/{print $1}' "./.env" | cut -d "=" -f2)
db_username=$(awk '/^DB_USERNAME=/{print $1}' "./.env" | cut -d "=" -f2)
db_password=$(awk '/^DB_PASSWORD=/{print $1}' "./.env" | cut -d "=" -f2)

if [ ! -f "./.env.review" ]; then
    echo "\033[35m.env.review does not exist. Not configuring environment from 1Password.\033[0m"
else
    if command -v op &> /dev/null; then
        echo "Configuring .env using 1Password"
        OP_VAULT="Web - Development" op inject --force -i .env.review -o $env_target
        sed -i $sed_prefix "s|%%APP_KEY%%|$app_key|g" $env_target
        sed -i $sed_prefix "s|%%APP_URL%%|$app_url|g" $env_target
        sed -i $sed_prefix "s|%%CENTRAL_DOMAIN%%|$app_review.review.dev.nodifi.cloud|g" $env_target
        sed -i $sed_prefix "s|%%PR_NUMBER%%|$pr_number|g" $env_target
        sed -i $sed_prefix "s|%%DB_DATABASE%%|$db_database|g" $env_target
        sed -i $sed_prefix "s|%%DB_USERNAME%%|$db_username|g" $env_target
        sed -i $sed_prefix "s|%%DB_PASSWORD%%|$db_password|g" $env_target

        if [[ "$env_target" != "./.env" ]]; then
            mv $env_target ./.env
        fi

        # Remove the .env.review file, otherwise Laravel will try and use this as the canonical one
        rm -rf ./.env.review
    else
        echo "\033[35mYou do not have 1Password CLI tools available\033[0m"
    fi
fi

if [ ! -f "storage/oauth-private.key" ] && [ ! -f "storage/oauth-public.key" ]; then
    echo "Generating passport keys..."
    php8.2 artisan passport:keys
fi

php8.2 artisan migrate --database=central
php8.2 artisan db:seed --database=central --class='Database\Seeders\HemsTableSeeder'
php8.2 artisan sync:product-bible

app_tenant=$(php8.2 artisan tenants:list | awk -v tenant="$app_review" '$0 ~ tenant {print $3}')

# To ensure we can run this multiple times, make sure that there isn't already an app tenant
if [ "$app_tenant" == "" ]; then
    # rewrite any hyphen (-) to an underscore (_) in the sanitised branch name
    # we use this for both the username and database
    snake_branch=$(echo "$app_review" | tr - _)

    echo "Creating App tenant [$tenant_guid] on [$app_review]..."
    # Grant access to all review databases for this database user,
    # otherwise it won't be able to run migrations/seeders, etc.
    mysql -e "grant all privileges on \`${pr_number}_review_%\`.* to \`$snake_branch\`@\`%\` with grant option; flush privileges;"
    mysql -e "create database if not exists \`${pr_number}_review_${tenant_guid}\`"
    mysql -e "insert into \`$snake_branch\`.tenants values ('$tenant_guid', '{\"id\":\"$tenant_guid\",\"name\":\"App\"}', now(), now())"
    mysql -e "insert ignore into \`$snake_branch\`.domains values (null, '$tenant_guid', 'app.$forge_domain', now(), now())"
fi

echo "Migrating App tenant [$tenant_guid]..."
php8.2 artisan tenants:migrate --tenants=$tenant_guid
php8.2 artisan tenants:seed --tenants=$tenant_guid
php8.2 artisan tenants:seed --tenants=$tenant_guid --class="Database\Seeders\Tenant\App\AppTenantSeeder"
php8.2 artisan tenants:seed --tenants=$tenant_guid --class="Database\Seeders\Flex\V1\FlexSeeder"
php8.2 artisan tenants:seed --tenants=$tenant_guid --class="Database\Seeders\Flex\V1\Flows\FlowSeeder"
php8.2 artisan hydrate:tenant-flows

echo "Preparing OpenAPI..."
php8.2 artisan openapi:generate
mv storage/app/docs/openapi.json public/openapi/openapi.json
php8.2 artisan openapi:generate client
mv storage/app/docs/openapi.json public/openapi/client/openapi.json

sudo -S service php8.2-fpm reload
