# Adding New Tenant
##### Tenants / Database

## Creating
As per the tenancy package docs, a tenant can be targeted for seeding like so:
```bash
php artisan tenants:create --domain[=DOMAIN]
```
This will print the created tenant id (guid) to the console, that ou can use for subsequent commands.
<br><br>
The `--domain` should be the full domain, where the subdomain is the tenant slug. Unless there's a very specific reason, the tenant slug should be all lowercase with no hyphens or any other special characters. Generally it shouldn't contain numbers, but if it does, they are treated as another lowercase letter e.g. `something123`.
<br><br>
Example:
```bash
php artisan tenants:create --domain=mytenant.domain.com
```

## Seeding


Any seeders made for specific tenants should be placed in the tenants seeder directory `database/seeds/{tenant}` and referenced by the tenants main seeder class in `database/seeds/{tenant}/{tenant}DatabaseSeeder.php`

It's generally easier just to duplicate an existing tenant's files and rename files and classes accordingly, then configure them as needed.

Note that the `Organisation` found in these seeders is currently a redundant concept, but it is still in most of these seeders. You can generally just leave it and update the slug to your tenant slug, and the seeder should run fine. We will look to remove this from the tenant seeder in a future ticket.

>{warning}
>**Do NOT seed passwords for production users**
>
>In the existing tenant user seeders (like those for nodifi at `Database\Seeds\Tenant\Nodifi\Seeders\UsersTableSeeder`), you'll notice that passwords for production environment users are never seeded. They are generated randomly to satisfy the required field, and can then be overwritten via artisan tinker using `Hash::make` or if you have access to the configured email, you can use the standard password reset feature on Nodifi Cloud login.
>
> This is a security precaution. We do not want unhashed user passwords in the codebase.

As per the tenancy package docs, a tenant can be targeted for seeding like so:
```bash
php artisan tenants:seed --class={seeder class} --tenants={tenant guid}
```
So, the tenants main seeder can then be called for the tenant like so:
```bash
php artisan tenants:seed --class=AlphaDatabaseSeeder --tenants={alpha tenant guid}
```
The command shown above will be called as part of the standard **Seed** or **Refresh** action initiated from the buttons on `/tenant-admin` web route, but the naming conventions must be followed for this to work (see below).



### Tenant Seeder Naming Conventions

The naming of the files, directories and classes for the tenant seeders should be strict conversions of the tenant's subdomain slug.

For example:


slug:

`mytenant`

files:
```bash
database/
-- seeds/
-- -- tenant/
-- -- -- mytenant/
-- -- -- -- MytenantDatabaseSeeder.php
-- -- -- -- seeders/
-- -- -- -- -- ThemesTableSeeder.php
-- -- -- -- -- GroupsTableSeeder.php
-- -- -- -- -- ( any other seeders )
```
Note that `MytenantDatabaseSeeder` treats `Mytenant` all as 1 word because that is how it is treated in the subdomain.

If the subdomain was `my-tenant` then the conversion for files/class names would be:


slug:

`my-tenant`

files:
```bash
database/
-- seeds/
-- -- tenant/
-- -- -- my-tenant/
-- -- -- -- MyTenantDatabaseSeeder.php
-- -- -- -- seeders/
-- -- -- -- -- ThemesTableSeeder.php
-- -- -- -- -- GroupsTableSeeder.php
-- -- -- -- -- ( any other seeders )
```

### Dev Tenant Seeders

To keep things clear and organised, when working with tenants that are purely for dev-environments/testing, use the same conventions as above but place the tenant folders inside the dev folder:

```bash
database/
-- seeds/
-- -- tenant/
-- -- -- dev/
-- -- -- -- my-test1/
-- -- -- -- -- MyTest1DatabaseSeeder.php
-- -- -- -- -- seeders/
-- -- -- -- -- -- ThemesTableSeeder.php
-- -- -- -- -- -- GroupsTableSeeder.php
-- -- -- -- -- -- ( any other seeders )
-- -- -- -- test2/
-- -- -- -- -- Test2DatabaseSeeder.php
-- -- -- -- -- seeders/
-- -- -- -- -- -- ThemesTableSeeder.php
-- -- -- -- -- -- GroupsTableSeeder.php
-- -- -- -- -- -- ( any other seeders )
```


### Client Seeders

Each tenant also has a client seeder (`ClientSeeder.php`), located in their respective `seeders` directory. You can add additional clients in the said file and just run your tenant seeder again to generate client secrets for them. They will then be stored in the `oauth_clients` table in your tenant database.

---
In addition to this, each tenant also gets a default client secret (`app`) that's generated from `PassportClientSeeder.php`, the client seeder's parent class.

> {danger} Refreshing your tenant will remove and replace ALL your client secrets

## Config

1. In `config/tenants.php` add the default config values for the tenant, using the tenant slug as the array key. Keep the tenants in alphabetical order.
2. In `config/dat.php` add the tenant values, using the tenant slug as the array key and the ALL CAPS conversion for the ENV variable names. Keep the tenants in alphabetical order. 

## Style

1. Add a directory at `resources/views/tenant/{tenant}/style.php` and configure the style file.
2. Add `logo.png` and `logo.svg` logo files in `public/assets/tenant/{tenant}/img/`.

>{info}
>**Test Tool**
>
>You can test email styles via the email tester tool at this path in your browser `/tools/email-tester?to={send-to-email-address}`

## Deployment

See the page on [Deployments](/{{route}}/{{version}}/deployments).

## Post-Deployment

Once you've done all of the above, there are some steps that need to be followed to complete the tenant configuration.
1. **Active Theme** - Set the `active-theme` for any seeded groups. You can do this via Postman or directly in the database if you have access. We do not do this via the seeder because this setting is technically operational data (a tenant user will be able to change their group's active theme), so we don't want to reset/override their preference next time our tenant seeder runs.
2. **Environment** - You'll need to add the credentials to the .env file that you added in the `config/dat.php` file. These credentials should come from the `nodifidata.user1` user and use the `nodifi-data` client that all tenants are configured to seed.

## Nodifi Cloud

WIP...

## Salesforce

WIP...