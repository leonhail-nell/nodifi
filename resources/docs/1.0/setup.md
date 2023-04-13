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
```bash
php artisan migrate --database=central
```

5. Set your tenant table prefix in your .env (optional) e.g.
```env
TENANT_DATABASE_PREFIX=my_prefix_
```

6. You will also need to specify the central domain of the api in the `.env` file. This is the part of the app that does not belong to any tenant. For example, your central domain may be `your-development-url.test`, which means tenants will be subdomains of this (i.e. `my-tenant.your-development-url.test`). More info on this can be found [here](https://tenancyforlaravel.com/docs/v2/central-app/#central-domains).
```env
CENTRAL_DOMAIN=your-development-url.test
```
7. Seed the central users. You'll need this to access the tenant-admin route (unless you're configured to a local env).
```bash
art db:seed --database=central --class="Database\Seeders\Central\CentralUserSeeder"
```

### 2. HTAccess

Depending on your environment/server, you may need to add the `.htaccess` file to Laravel's public directory before you can load it in the browser. For instance, on our AWS envs, the htaccess looks like this:
```bash
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
       Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Handle Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```
I think this is a standard Laravel `.htaccess` file, but it's not currently part of this repository, so is here for your convenience, if you need it.

### 2. Create a tenant to work with.

1. You'll need to go to `your-development-url.test/tenant-admin` and create a tenant. To do this, enter the tenant's name and click 'Add Tenant'.
2. You can then **migrate**, **seed**, run **flex** seeder there.
3. You can also **refresh** (re-runs migrations) and **delete** the tenant

> {info}
> **Server Configuration**
>
> When deploying onto the server, there may be additional tasks/considerations for each new tenant. Such concerns are documented [here](/{{route}}/{{version}}/server/digital-pacific).

### 3. Create a method to access the API.

This uses Laravel Passport. First you'll need to generate the keys:

```bash
php artisan passport:keys
```

### 4. Access the API.

The `client_id` and `client_secret` are seeded on each tenants `oauth_clients` table, you can use them to access the API as demonstrated in the Postman example collection. Please use the appropriate client for your connection e.g. if you're connecting from **workato**, use the `workato` client. If your client is not listed, we may need to add it to the seeder and run the seeder again.

### 6. Initiate Flex and create a Flow.

This will be done already via the afore mentioned **flex** seeder, but if you need to run the commands individually, you can do so like this:

```bash
// seed flex system
php artisan tenants:seed --class="Database\Seeders\Flex\V1\FlexSeeder" --tenants=[uuid]

// create flow
php artisan tenants:seed --class="Database\Seeders\Flex\V1\Flows\FlowSeeder" --tenants=[uuid]

// generate config for flow
php artisan flow:config --id=[flow_id] --tenants=[uuid]
```
