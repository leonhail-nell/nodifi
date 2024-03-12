#!/bin/bash

set -e

site_id=$(curl -s https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN" | jq -c ".sites[] | select(.repository_branch != null and .repository_branch != \"\" and .repository_branch == \"$FORGE_BRANCH\") | .id")
recipe_id=$(curl -s https://forge.laravel.com/api/v1/recipes -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN" | jq -c ".recipes[] | select(.name == \"Deploy $FORGE_BRANCH environment\") | .id")

if [[ "$recipe_id" -ne "" ]]; then
    echo "Cleaning up review recipes..."
    curl -s -X DELETE https://forge.laravel.com/api/v1/recipes/$recipe_id -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN"
fi

if [[ "$site_id" -ne "" ]]; then
    echo "Cleaning up review databases..."
    curl -s -X POST https://forge.laravel.com/api/v1/servers/$FORGE_SERVER/sites/$site_id/commands -H 'Content-Type: application/json' -H 'Accept: application/json' -H "Authorization: Bearer $FORGE_TOKEN" -d "{\"command\":\"sh deploy/cleanup_db.sh\"}"
fi
