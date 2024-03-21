#!/bin/bash

set -e

sed_prefix=""

if [[ `uname` == 'Darwin' ]]; then
    sed_prefix=" \"\""
fi

tenant_guid="fc630159-0075-4b2a-bd32-1c7b25929f66"
pr_number=$(cat ./pr | tr -d "\n")
forge_branch=$(cat ./branch | tr -d "\n")
app_review="$(echo $forge_branch | sed -r s/[\/]+//g | sed -r s/[^a-zA-Z0-9\-]+/_/g | sed -r s/^_+\|_+$//g | tr A-Z a-z )"
forge_domain="$app_review.review.dev.nodifi.cloud"

echo "Setting up review environment for #$pr_number on branch $forge_branch with domain $forge_domain..."

common=$(realpath `pwd`/../common)

if [ ! -f "./site_id" ]; then
    echo "Fetching Forge Site ID..."
    site_id=$(curl -s https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN" | jq -c ".sites[] | select(.name | contains(\"$forge_domain\")) | .id")

    if [ "$site_id" == "" ]; then
        echo "Could not identify site id for $forge_domain!"
    else
        echo "$site_id" > site_id

        echo "Setting up wildcards and app tenant alias..."
        curl -s -X PUT https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites/$site_id -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN" -d "{\"wildcards\":true,\"aliases\":[\"app.$forge_domain\"]}"

        echo "Removing default certificate..."
        certificate_id=$(curl -s -X GET https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites/$site_id/certificates -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN" | jq -c ".certificates[] | select(.domain | contains(\"$forge_domain\")) | .id")

        curl -s -X DELETE https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites/$site_id/certificates/$certificate_id -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN"

        echo "Creating new certificate with wildcard..."
        certificate_id=$(curl -s -X POST https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites/$site_id/certificates/letsencrypt -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN" -d "{\"domains\":[\"*.$forge_domain\", \"$forge_domain\"],\"dns_provider\":{\"type\":\"route53\",\"route53_key\":\"$ROUTE53_KEY\",\"route53_secret\":\"$ROUTE53_SECRET\"}}" | jq -c ".certificate | .id")

        echo "Activating new certificate..."
        curl -s -X POST https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites/$site_id/certificates/$certificate_id/activate -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN"

        echo "Updating deployment script..."
        curl -s -X PUT https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites/$site_id/deployment/script -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN" -d "{\"content\":\"cd /home/forge/$forge_domain\ngit pull origin \$FORGE_SITE_BRANCH\n\n \$FORGE_COMPOSER install --no-interaction --prefer-dist --optimize-autoloader\n\n( flock -w 10 9 || exit 1\n    echo 'Restarting FPM...'; sudo -S service \$FORGE_PHP_FPM reload ) 9>/tmp/fpmlock\n\nif [ -f artisan ]; then\n    \$FORGE_PHP artisan migrate --database=central\n    \$FORGE_PHP artisan tenants:migrate --tenants=$tenant_guid\n    \$FORGE_PHP artisan tenants:seed --tenants=$tenant_guid\n    \$FORGE_PHP artisan tenants:seed --tenants=$tenant_guid --class='Database\\\Seeders\\\Tenant\\\App\\\AppTenantSeeder'\n    \$FORGE_PHP artisan tenants:seed --tenants=$tenant_guid --class='Database\\\Seeders\\\Flex\\\V1\\\FlexSeeder'\n    \$FORGE_PHP artisan tenants:seed --tenants=$tenant_guid --class='Database\\\Seeders\\\Flex\\\V1\\\Flows\\\FlowSeeder'\n    \$FORGE_PHP artisan openapi:generate\n    mv storage/app/docs/openapi.json public/openapi/openapi.json\n    \$FORGE_PHP artisan openapi:generate client\n    mv storage/app/docs/openapi.json public/openapi/client/openapi.json\n\n    \$FORGE_PHP artisan airdrop:download\n    if [ ! -f \".airdrop_skip ]; then \n\n        echo 'Preparing frontend...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s > /dev/null 2>&1\n        echo 'Generating PDF...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s pdf > /dev/null 2>&1\n        echo 'Generating types...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s generate > /dev/null 2>&1\n        echo 'Building nodifi-react...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s workspace nodifi-react build > /dev/null 2>&1\n        echo 'Building federated nodifi-react...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s workspace nodifi-react build-federation > /dev/null 2>&1\n        echo 'Building nodifi-react storybook...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s workspace nodifi-react build-storybook > /dev/null 2>&1\n      echo 'Building nodifi-react files...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s workspace nodifi-react build-files > /dev/null 2>&1\n        echo 'Building nodifi-inertia widget...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s workspace nodifi-inertia widget:build > /dev/null 2>&1\n        echo 'Building nodifi-inertia...'\n    NODE_OPTIONS='--max-old-space-size=6096' yarn -s workspace nodifi-inertia build > /dev/null 2>&1\n    fi    \$FORGE_PHP artisan airdrop:upload\nfi\",\"auto_source\":true}"
    fi
fi
