# Get the API up and running. (WINDOWS SETUP)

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
11. Access the tenant-admin page. `http://nodifidb.test/tenant-admin`
12. Create a tenant and migrate and seed.
13. Add subdomain/tenant to your host file. (e.g. your-tenant.nodifidb.test)
14. Run this seeder to create an `admin` user for the LOCAL environment and setup the client and client secret. Use your tenant's UUID.
    `php artisan tenants:seed --class="Database\Seeders\Tests\LocalTenantSetupSeeder" --tenants=your-tenant-uuid`
15. Generate Passport Keys
    `php artisan passport:keys`
---

You can now try to generate an API token. Here are the data you need to start.

* `request url`: (POST) `your-tenant.nodifidb.test/oauth/token`

Body:

* `client_id`: check in the `oauth_client` table
* `client_secret`: check in the `oauth_client` table
* `username`: admin
* `password`: secret
* `grant_type`: password

See how to access resource API in the tenant api documentation (e.g. `your-tenant.nodifidb.test/api/docs/v1/introduction`).
You can try the token generation and all api requests in Postman.
