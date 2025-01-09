#!/usr/bin/env bash

echo "# Preparing backend #"

if ! [ -f "./database/telescope.sqlite" ]; then
    echo "Telescope DB does not exist, creating now..."
    touch database/telescope.sqlite
else
    echo "Telescope DB already exists"
fi

if ! [ -f "./storage/oauth-private.key" -a -f "./storage/oauth-public.key" ]; then
    echo "Passport keys do not exist"
    php artisan passport:keys
else
    echo "Passport keys already exist"
fi

echo "# Running central migrations and seeder #"

php artisan migrate
php artisan hems:populate-tables

echo "# Preparing OpenAPI #"

php artisan openapi:generate
mv storage/app/docs/openapi.json public/openapi/openapi.json
php artisan openapi:generate client
mv storage/app/docs/openapi.json public/openapi/client/openapi.json

# Check to see if a tenant already exists or not. This will prevent multiple tenants from being created in
# the same database and seeded multiple times.
num_tenants=`echo "$(php artisan tenant:list | wc -l)-1" | bc`

if [ "$num_tenants" -lt 1 ]; then
    echo "# Adding initial tenant #"

    php artisan tinker --execute='$tenant = Tenant::create(['\''name'\'' => '\'${REVIEW_TENANT_NAME}\'']);$tenant->createDomain(['\''domain'\'' => '\'${REVIEW_TENANT_DOMAIN}\'']);$tenant->createDomain(['\''domain'\'' => '\'${REVIEW_AFX_DOMAIN}\'']);'

    echo "# Migrate and seed #"

    php artisan tenants:migrate
    php artisan tenants:seed
    php artisan tenants:seed --class="Database\Seeders\Tenant\App\AppTenantSeeder"
    php artisan tenants:seed --class="Database\Seeders\Tenant\App\ReferralHubSeeder"
    php artisan tenants:seed --class="Database\Seeders\Tenant\App\ReferralHubAgreementTermsSeeder"
    php artisan tenants:seed --class="Database\Seeders\Tenant\App\FormulaSeeder"
else
    echo "Tenant already created"
fi

echo "# Fix permissions for Apache #"

chown www-data:www-data database/telescope.sqlite
chown -R www-data:www-data storage/

echo "Done!"
