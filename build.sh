#!/usr/bin/env bash

echo "# Preparing backend #"

if ! [ -f "./storage/oauth-private.key" -a -f "./storage/oauth-public.key" ]; then
    echo "Passport keys do not exist"
    php artisan passport:keys
else
    echo "Passport keys already exist"
fi

echo "# Running central migrations and seeder #"

php artisan migrate
php artisan hems:populate-tables

# Check to see if a tenant already exists or not. This will prevent multiple tenants from being created in
# the same database and seeded multiple times.
num_tenants=`echo "$(php artisan tenant:list | wc -l)-1" | bc`

if [ "$num_tenants" -lt 1 ]; then
    echo "# Adding initial tenant #"

    php -d memory_limit=-1 artisan tinker --execute='$tenant = Tenant::create(['\''id'\'' => '\'d5a6d348-747c-4c65-83ea-fcda1b724486\'', '\''name'\'' => '\'${REVIEW_TENANT_NAME}\'']);$tenant->createDomain(['\''domain'\'' => '\'${REVIEW_TENANT_DOMAIN}\'']);$tenant->createDomain(['\''domain'\'' => '\'${REVIEW_INTRODUCER_PORTAL_DOMAIN}\'']);$tenant->createDomain(['\''domain'\'' => '\'${REVIEW_AFX_DOMAIN}\'']);$tenant->createDomain(['\''domain'\'' => '\'${REVIEW_CUSTOMER_PORTAL_DOMAIN}\'']);'

    echo "# Migrate and Seed Tenant #"

    php artisan tenants:migrate
    php artisan tenants:seed
    php artisan tenants:seed --class="Database\Seeders\Tenant\App\AppTenantSeeder"

    echo "# Create Quotes DB #"

    mysql -u root -p${QUOTES_ROOT_PASSWORD} --host=${QUOTES_DB_HOST} -e "CREATE DATABASE ${QUOTES_DB_DATABASE};"
fi

echo "# Migrate and seed tenants #"

php artisan tenants:migrate
php artisan tenants:seed
php artisan tenants:seed --class="Database\Seeders\Tenant\App\ReferralHubSeeder"
php artisan tenants:seed --class="Database\Seeders\Tenant\App\ReferralHubAgreementTermsSeeder"
php artisan tenants:seed --class="Database\Seeders\Tenant\App\FormulaSeeder"
php artisan migrate --database="quotes" --path="database/migrations/quotes"
php artisan db:seed --class="Database\Seeders\Quotes\QuotesSystemSeeder" --database="quotes"
php artisan tenants:seed --class="Database\Seeders\IntroducerPortalUserSeeder"
php artisan tenants:seed --class="Database\Seeders\Tenant\App\InsightsInteractionPromptsSeeder"

echo "# Fix permissions for Apache #"

chown -R www-data:www-data storage/

echo "Done!"
