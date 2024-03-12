#!/bin/bash

set -e

. deploy/common.sh

site_path=$(pwd | tr -d "\n")

echo "Running recipe for $site_path..."

if [ -f "./deploy_recipe" ]; then
    recipeId=$(cat ./deploy_recipe | tr -d "\n")
    echo "Found existing deploy recipe {$recipeId}..."
else
    recipeId=$(curl -s -X POST https://forge.laravel.com/api/v1/recipes -H "Content-Type: application/json" -H "Accept: application/json" -H "Authorization: Bearer $FORGE_TOKEN" -d "{\"name\": \"Deploy $forge_branch environment\", \"user\": \"forge\", \"script\": \"cd $site_path && . deploy/review_backend.sh && . deploy/review_frontend.sh\"}" | jq -r '.recipe.id')
    echo "Created new deploy recipe {$recipeId}..."
fi

if [[ "$recipeId" -ne "" ]]; then
    curl -X POST https://forge.laravel.com/api/v1/recipes/$recipeId/run -H "Content-Type: application/json" -H "Accept: application/json" -H "Authorization: Bearer $FORGE_TOKEN" -d "{\"servers\": [$FORGE_SERVER], \"notify\": true}"

    echo "Ran deploy recipe {$recipeId}!"

    echo $recipeId > ./deploy_recipe
fi
