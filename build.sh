echo "\033[36m###########################"
echo "#    Preparing backend    #"
echo "###########################\033[0m"

#composer install

if ! [ -f "./.env" ]; then
    echo "Copying .env.example to .env..."
    cp .env.example .env
else
    echo "\033[35m.env file already exists\033[0m"
fi

if [ ! -f "./.env.testing" ] && command -v op &> /dev/null; then
    echo "Copying .env.testing from 1Password"
    op item get .env.testing --fields label=notesPlain --vault "Web - Development" >> .env.testing
else
    echo "\033[35m.env.testing already exists or you do not have 1Password CLI tools available\033[0m"
fi

if ! grep -qE "^APP_KEY=base64:" ./.env
then
    echo "APP_KEY doesn't exist..."
    php artisan key:generate
else
    echo "\033[35mAPP_KEY is already set\033[0m"
fi

if ! [ -f "./storage/oauth-private.key" -a -f "./storage/oauth-public.key" ]; then
    echo "Passport keys do not exist"
    php artisan passport:keys
else
    echo "\033[35mPassport keys already exist\033[0m"
fi

php artisan migrate

echo "\033[32mDone!"

echo ""
echo "\033[36m###########################"
echo "#   Preparing frontend    #"
echo "###########################\033[0m"

if [ command -v npm &> /dev/null || command -v node &> /dev/null ]; then
    if [ ! command -v yarn &> /dev/null ]; then
        echo "Installing Yarn..."
        echo "NPM version: \c"
        npm -v
        echo "Node version: \c"
        node -v
        npm install -g yarn
    fi

    echo "Installing dependencies"
    yarn -s
    echo "Generating PDF..."
    yarn -s pdf 2&>1 /dev/null
    echo "Generating types..."
    yarn -s generate 2&>1 /dev/null
    echo "Building nodifi-react..."
    yarn -s workspace nodifi-react build 2&>1 /dev/null
    echo "Building federated nodifi-react..."
    yarn -s workspace nodifi-react build-federation 2&>1 /dev/null
    echo "Building nodifi-react storybook..."
    yarn -s workspace nodifi-react build-storybook 2&>1 /dev/null
    echo "Building nodifi-react files..."
    yarn -s workspace nodifi-react build-files 2&>1 /dev/null
    echo "Building nodifi-inertia widget..."
    yarn -s workspace nodifi-inertia widget:build 2&>1 /dev/null
    echo "Building nodifi-inertia..."
    yarn -s workspace nodifi-inertia build 2&>1 /dev/null

    echo "\033[32mDone!"
else
    echo "\033[35mUnable to detect node or npm\033[0m"
fi

echo ""
echo "\033[36m###########################"
echo "#    Preparing OpenAPI    #"
echo "###########################\033[0m"

php artisan openapi:generate
mv storage/app/docs/openapi.json public/openapi/openapi.json
php artisan openapi:generate client
mv storage/app/docs/openapi.json public/openapi/client/openapi.json

echo "\033[32mDone!"
