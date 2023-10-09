## Getting Started

### About

The Nodifi Codebase

### Prerequisites

-   [Node.js](https://nodejs.org/en/) - Javascript runtime
-   [Yarn](https://yarnpkg.com/en/) - Dependency management
-   [Composer](https://getcomposer.org/) - Dependency management
-   [PHP](https://www.php.net/) - PHP runtime
-   [MySQL](https://www.mysql.com/) - Database
-   [Valet](https://laravel.com/docs/8.x/valet) - Local development environment

### Installing

1. Clone this repo [Nodifi-Data](https://github.com/positivegroup/nodifi-data)

#### Backend

1. Install dependecies  
   `composer install`
2. Create your .env and copy credentials from 1pass  
   `cp .env.example .env`
3. Generate app key  
   `php artisan key:generate`
4. Create database  
   `dat_central`
5. Setup database  
   `php artisan migrate --database=dat_central`
6. Run seeder  
   `php artisan tenants:seed --class="Database\Seeders\Test\LocalTenantSetupSeeder" --tenants={tenant-uuid}`
7. Generate passport keys  
   `php artisan passport:keys`

#### Frontend

1. Install dependencies  
   `yarn`

##### Frontend (Vue3 + Inertia)

1. Start dev server  
   `yarn dev`
2. Visit in your browser  
   `https://nodifi-data.test/`

#### Frontend (React UI)

1. Build the project  
   `yarn react-ui:build`

### Development

The components found in the `React-UI` frontend can be imported into our `Vue3 + Inertia` frontend or other platforms.
You can `--watch` and hot-reload with Vite for developing locally on both projects at the same time.

1. Watch for changed files  
   `yarn react-ui:watch`
2. Import components from `React-UI`  
   `import { MyComponent } from '@react-ui`

### Installing New Dependencies

Your can use workspaces to install new dependencies to each frontend project and yarn will organise and handle where these dependancies get installed.

1. Install new dependency from root directory  
   `yarn workspace react-ui add @mui/material`  
   `yarn workspace nodifi-data add tailwindcss`

### Running Scripts (Workspaces)

1. Run certain scripts using workspaces  
   `yarn workspace react-ui build`  
   `yarn workspace nodifi-data build`

### Get the API up and running. (WINDOWS SETUP)

1. [Download, install, and run Laragon](https://laragon.org/download/)
2. [Setup your SSH on Bitbucket](https://bitbucket.org/account/settings/ssh-keys/)
3. Clone the repository
   `git clone git@bitbucket.org:pgadevs/dat.git`
4. Change Laragon's Document Root to your local repo, the path should be `...\dat`
5. Install dependencies.
   `composer install`
6. Create your .env
   `cp .env.example .env`
7. Generate app key
   `php artisan key:generate`
8. Create databases named `dat_central` and `dummy`
9. Setup central database.
   `php artisan migrate --database=central`
10. Add an .htaccess file in your public folder

```html
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c> Options -MultiViews -Indexes </IfModule>

    RewriteEngine On # Handle Authorization Header RewriteCond %{HTTP:Authorization} . RewriteRule .* -
    [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}] # Handle Front Controller... RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f RewriteRule ^ index.php [L]
</IfModule>
```

11. Access the tenant-admin page. `http://nodifidb.test/admin`
12. Create a tenant and migrate and seed.
13. Add subdomain/tenant to your host file. (e.g. your-tenant.nodifidb.test)
14. Run this seeder to create an `admin` user for the LOCAL environment and setup the client and client secret. Use your tenant's UUID.
    `php artisan tenants:seed --class="Database\Seeders\Tests\LocalTenantSetupSeeder" --tenants=your-tenant-uuid`
15. Generate Passport Keys
    `php artisan passport:keys`

---

You can now try to generate an API token. Here are the data you need to start.

-   `request url`: (POST) `your-tenant.nodifidb.test/oauth/token`

Body:

-   `client_id`: check in the `oauth_client` table
-   `client_secret`: check in the `oauth_client` table
-   `username`: admin
-   `password`: secret
-   `grant_type`: password

See how to access resource API in the tenant api documentation (e.g. `your-tenant.nodifidb.test/api/docs/v1/introduction`).
You can try the token generation and all api requests in Postman.
