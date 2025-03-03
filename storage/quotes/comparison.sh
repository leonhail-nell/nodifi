#!/bin/bash

set -e

LIGHTNING_URL=
LIGHTNING_USER=
LIGHTNING_PASS=

NODIFI_URL=
NODIFI_CLIENT_ID=
NODIFI_CLIENT_SECRET=
NODIFI_CLIENT_USER=
NODIFI_CLIENT_PASS=

commercial=("../../tests/fixtures/quotes/commercial_1.json" "../../tests/fixtures/quotes/commercial_2.json" "../../tests/fixtures/quotes/commercial_3.json" "../../tests/fixtures/quotes/commercial_4.json" "../../tests/fixtures/quotes/commercial_5.json" "../../tests/fixtures/quotes/commercial_6.json" "../../tests/fixtures/quotes/commercial_7.json" "../../tests/fixtures/quotes/commercial_8.json" "../../tests/fixtures/quotes/commercial_9.json" "../../tests/fixtures/quotes/commercial_10.json")
consumer=("../../tests/fixtures/quotes/consumer_1.json" "../../tests/fixtures/quotes/consumer_2.json" "../../tests/fixtures/quotes/consumer_3.json" "../../tests/fixtures/quotes/consumer_4.json" "../../tests/fixtures/quotes/consumer_5.json" "../../tests/fixtures/quotes/consumer_6.json" "../../tests/fixtures/quotes/consumer_7.json" "../../tests/fixtures/quotes/consumer_8.json" "../../tests/fixtures/quotes/consumer_9.json" "../../tests/fixtures/quotes/consumer_10.json")

fetch_lightning () {
    # First we authenticate to get a token
    token=`http POST $LIGHTNING_URL/api/login Accept:application/json Content-Type:application/json email==$LIGHTNING_USER password==$LIGHTNING_PASS|jq -r '.data.token'`

    output=$(basename $1)
    output="./lightning/$output"

    # Then we fetch the quote response
    echo "Writing lightning response to $output..."
    http POST $LIGHTNING_URL/api/v1/quotes/run Accept:application/json Content-Type:application/json "token==$token" < "$1" | jq --indent 2 > "$output"
}

fetch_nodifi () {
    # First we authenticate to get a token
    token=`http --multipart POST $NODIFI_URL/oauth/token Accept:application/json 'grant_type=password' client_id=$NODIFI_CLIENT_ID client_secret=$NODIFI_CLIENT_SECRET username=$NODIFI_CLIENT_USER password=$NODIFI_CLIENT_PASS|jq -r '.access_token'`

    output=$(basename $1)
    output="./nodifi/$output"

    # Then we fetch the quote response
    echo "Writing Nodifi response to $output..."
    http -A bearer -a "$token" POST $NODIFI_URL/api/v1/run/quote Content-Type:application/json Accept:application/json < "$1"|jq --indent 2 > "$output"
}

for file in ${commercial[@]}; do
    echo "Fetching commercial results from lightning for $file..."
    fetch_lightning "$file"

    echo "Fetching commercial results from Nodifi for $file..."
    fetch_nodifi "$file"
done

for file in ${consumer[@]}; do
    echo "Fetching consumer results from lightning for $file..."
    fetch_lightning "$file"

    echo "Fetching consumer results from Nodifi for $file..."
    fetch_nodifi "$file"
done
