# Dat
## Local/Development Installation
### 1. Setup the Laravel framework.

1. Clone.
`git clone <url>`

2. Install dependencies.
`composer install`

3. Generate environment configuration.
```bash
cp .env.example .env
php artisan key:generate
nano .env
```

4. Create central database.
`php artisan migrate --database=central`

5. Set your tenant table prefix in your .env (optional) e.g.
`TENANT_DATABASE_PREFIX=my_prefix_`

6. You will also need to specify the central domain of the api in the `.env` file. This is the part of the app that does not belong to any tenant. For example, your central domain may be `your-development-url.test`, which means tenants will be subdomains of this (i.e. `my-tenant.your-development-url.test`). More info on this can be found [here](https://tenancyforlaravel.com/docs/v2/central-app/#central-domains).
```env
CENTRAL_DOMAIN=your-development-url.test
```

### 2. Create a tenant to work with.

1. You'll need to go to `your-development-url.test/tenant-admin` and create a tenant. To do this, enter the tenant's name and click 'Add Tenant'.
2. You can then **migrate**, **seed**, run **flex** seeder there.
3. You can also **refresh** (re-runs migrations) and **delete** the tenant

### 3. Create a method to access the API.

This uses Laravel Passport. First you'll need to generate the keys and secrets:

```bash
php artisan passport:keys
php artisan passport:client --password
```

### 4. Access the API.

Once you have the `client_id` and `client_secret`, you can use them to access the API as demonstrated in the Postman example collection.

### 5. Generate sample data.

You can use `DaveTestController.php` and `ExampleTestController.php` to generate sample data by accessing the `/test/dave` and `/test/example` routes respectively.

### 6. Initiate Flex and create a Flow.

```bash
// seed flex system
php artisan tenants:seed --class=FlexSeeder --tenants=[uuid]

// create flow
php artisan tenants:seed --class=FlowSeeder --tenants=[uuid]

// generate config for flow
php artisan flow:config --id=[flow_id] --tenants=[uuid]
```
