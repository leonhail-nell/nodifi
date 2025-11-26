#!/usr/bin/env bash

echo "# Preparing backend #"

if ! [ -f "./storage/oauth-private.key" -a -f "./storage/oauth-public.key" ]; then
    echo "Passport keys do not exist"
    php artisan passport:keys
else
    echo "Passport keys already exist"
fi

echo "# Create Quotes DB #"

mysql -u root -p${QUOTES_ROOT_PASSWORD} --host=${QUOTES_DB_HOST} -e "CREATE DATABASE IF NOT EXISTS ${QUOTES_DB_DATABASE};"

echo "# Create Knowledge DB #"

mysql -u root -p${KNOWLEDGE_ROOT_PASSWORD} --host=${KNOWLEDGE_DB_HOST} -e "CREATE DATABASE IF NOT EXISTS ${KNOWLEDGE_DB_DATABASE};"

echo "# Migrate and Seed #"

php artisan migrate
php artisan migrate --database="quotes" --path="database/migrations/quotes"
php artisan migrate --database="knowledge" --path="database/migrations/knowledge"

php artisan db:seed
php artisan db:seed --class="Database\Seeders\PlatformsSeeder"
php artisan db:seed --class="Database\Seeders\Tenant\App\AppTenantSeeder"
php artisan db:seed --class="Database\Seeders\Tenant\App\ReferralHubSeeder"
php artisan db:seed --class="Database\Seeders\Tenant\App\ReferralHubAgreementTermsSeeder"
php artisan db:seed --class="Database\Seeders\Tenant\App\FormulaSeeder"
php artisan db:seed --class="Database\Seeders\IntroducerPortalUserSeeder"
php artisan db:seed --class="Database\Seeders\CustomerPortalUserSeeder"
php artisan db:seed --class="Database\Seeders\Quotes\QuotesSystemSeeder" --database="quotes"

echo "# Create HEMS information #"

# php artisan hems:populate-tables
php artisan db:seed --class="Database\Seeders\Knowledge\HemsTableSeeder" --database="knowledge"

echo "# Fix permissions for Apache #"

chown -R www-data:www-data storage/

echo "Done!"
