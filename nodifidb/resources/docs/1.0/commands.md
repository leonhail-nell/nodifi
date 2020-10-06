# Console Commands
## Tenancy Package Commands
The tenancy package comes with a set of `tenants:` and `tenancy:` commands. [Read more here](https://tenancyforlaravel.com/docs/v2/console-commands/) or see a list of the commands by running:
```bash
php artisan list
```
----------

## Tenancy Additional Commands
In addition, we have added the following commands:

----
#### Deleting Tenants

1. Delete a tenant:
```bash
php artisan tenants:delete --tenants={tenant_id}
```

2. Delete a tenant and drop the tenant database:
```bash
php artisan tenants:delete --tenants={tenant_id} --database
```

----------

## Other commands

### Rename a column
This renames a table's column and also updates the fields table. See --help option for more info.
```bash
php artisan column:rename {resource} {original_column_name(s)} {new_column_name(s)} --tenants={tenant_id}
```

### Make a Tenancy Test
This creates a feature/unit test that's tenant ready. See --help option for more info.
```bash
php artisan make:tenancy-test {name} --unit
```