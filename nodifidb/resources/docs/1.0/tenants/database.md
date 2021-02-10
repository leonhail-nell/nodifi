# Database
##### Tenants / Database

## Seeding

As per the tenancy package docs, a tenant can be targeted for seeding like so:
```bash
php artisan tenants:seed --class={seeder class} --tenants={tenant guid}
```
Any seeders made for specific tenants should be placed in the tenants seeder directory `database/seeds/{tenant}` and referenced by the tenants main seeder class in `database/seeds/{tenant}/{tenant}DatabaseSeeder.php`

The tenants main seeder can then be called for the tenant like so:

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