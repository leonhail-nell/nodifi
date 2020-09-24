# Dat
## Local/Development Installation
### 1. Setup the Laravel framework.

```
# Clone.
git clone <url>

# Install dependencies.
composer install

# Generate environment configuration.
cp .env.example .env
php artisan key:generate
nano .env

# Create central database.
php artisan migrate --database=central

# Set your tenant table prefix in your .env (optional) e.g.
TENANT_DATABASE_PREFIX=my_prefix_
```

You will also need to specify the central domain of the api in the `.env` file. This is the part of the app that does not belong to any tenant. For example, your central domain may be `your-development-url.test`, which means tenants will be subdomains of this (i.e. `my-tenant.your-development-url.test`). More info on this can be found [here](https://tenancyforlaravel.com/docs/v2/central-app/#central-domains).

Update the `CENTRAL_DOMAIN` variable in the `.env` file:
```
CENTRAL_DOMAIN=your-development-url.test
```

### 2. Create a tenant to work with.

You'll need to go to `your-development-url.test/tenant-admin` and create a tenant. To do this, enter the tenant's URL (e.g. `my-tenant.your-development-url.test`) and click 'Add'.

After this, you can create the tenant's database:

```
php artisan tenants:migrate --tenants=[uuid]
php artisan tenants:seed --tenants=[uuid] --class=DatabaseSeeder
php artisan tenants:seed --tenants=[uuid] --class=LocalUserSeeder
```

### 3. Create a method to access the API.

This uses Laravel Passport. First you'll need to generate the keys and secrets:

```
php artisan passport:keys
php artisan passport:client --password
```

### 4. Access the API.

Once you have the `client_id` and `client_secret`, you can use them to access the API as demonstrated in the Postman example collection.

### 5. Generate sample data.

You can use `DaveTestController.php` and `ExampleTestController.php` to generate sample data by accessing the `/test/dave` and `/test/example` routes respectively.

### 6. Initiate Flex and create a Flow.

```
// seed flex system
php artisan tenants:seed --class=FlexSeeder --tenants=[uuid]

// create flow
php artisan tenants:seed --class=FlowSeeder --tenants=[uuid]

// generate config for flow
php artisan flow:config --id=[flow_id] --tenants=[uuid]
```
