#!/bin/bash

set -e

pr=$(cat ./pr | tr -d "\n")
branch=$(cat ./branch | tr -d "\n")
db_user=$(echo "$branch" | tr - _)

echo "Removing databases related to #$pr..."
databases="$(mysql -sbe "show databases like '$pr%'")"

for db in $databases; do
    echo "Removing $db..."
    mysql -e "drop database \`$db\`"
done

mysql -e "revoke all privileges, grant option from \`$db_user\`@\`%\`; flush privileges; drop user \`$db_user\`@\`%\`;"
