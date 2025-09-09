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
echo "# Migrate and Seed #"

php artisan migrate
php artisan db:seed
php artisan db:seed --class="Database\Seeders\Tenant\App\AppTenantSeeder"

echo "# Create Quotes DB #"

mysql -u root -p${QUOTES_ROOT_PASSWORD} --host=${QUOTES_DB_HOST} -e "CREATE DATABASE ${QUOTES_DB_DATABASE};"

echo "# Create Knowledge DB #"

mysql -u root -p${KNOWLEDGE_ROOT_PASSWORD} --host=${KNOWLEDGE_DB_HOST} -e "CREATE DATABASE ${KNOWLEDGE_DB_DATABASE};"

echo "# Migrate and seed #"

php artisan db:seed --class="Database\Seeders\Tenant\App\ReferralHubSeeder"
php artisan db:seed --class="Database\Seeders\Tenant\App\ReferralHubAgreementTermsSeeder"
php artisan db:seed --class="Database\Seeders\Tenant\App\FormulaSeeder"
php artisan migrate --database="quotes" --path="database/migrations/quotes"
php artisan migrate --database="knowledge" --path="database/migrations/knowledge"
php artisan db:seed --class="Database\Seeders\Quotes\QuotesSystemSeeder" --database="quotes"
php artisan db:seed --class="Database\Seeders\IntroducerPortalUserSeeder"
php artisan db:seed --class="Database\Seeders\Tenant\App\InsightsInteractionPromptsSeeder"
php artisan db:seed --class="Database\Seeders\Knowledge\HemsTableSeeder" --database="knowledge"
php artisan db:seed --class="Database\Seeders\IntroducerPortalUserSeeder"

echo "# Fix permissions for Apache #"

chown -R www-data:www-data storage/

echo "Done!"
