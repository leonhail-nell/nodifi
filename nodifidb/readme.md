# Get the API up and running.

1. [Download, install, and run Laragon](https://laragon.org/download/)
2. [Setup your SSH on Bitbucket](https://bitbucket.org/account/settings/ssh-keys/)
3. Clone the repository
    `git clone git@bitbucket.org:pgadevs/dat.git`
4. Install dependencies.
    `composer install`
5. Create your .env
    `cp .env.example .env`
6. Generate app key
    `php artisan key:generate`
7. Create a database named `dat_central`
8. Setup central database.
    `php artisan migrate --database=central`
9. Add an .htaccess file in your public folder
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
10. Access the tenant-admin page. `http://nodifidb.test/tenant-admin`
11. Create a tenant and migrate and seed.
12. Run this seeder to create an `admin` user for the LOCAL environment and setup the client and client secret. Use your tenant's UUID.
    `php artisan tenants:seed --class=LocalTenantSetupSeeder --tenants=your-tenant-uuid`

---

You can now try to generate an API token. Here are the data you need to start.

* `request url`: your-tenant.nodifidb.test/oauth/token

Body:

* `client_id`: check in the `oauth_client` table
* `client_secret`: check in the `oauth_client` table
* `username`: admin
* `password`: secret
* `grant_type`: password