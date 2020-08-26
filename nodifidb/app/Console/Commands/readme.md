# Console Commands
## Tenancy Package Commands
The tenancy package comes with a set of `tenants:` and `tenancy:` commands. [Read more here](https://tenancyforlaravel.com/docs/v2/console-commands/) or see a list of the commands by running:
```
php artisan list
```
## Tenancy Additional Commands
In addition, we have added the following commands:
#### Delete Tenants
Delete a tenant:
```
php artisan tenants:delete --tenants={tenant_id}
```
Delete a tenant and drop the tenant database:
```
php artisan tenants:delete --tenants={tenant_id} --database
```


