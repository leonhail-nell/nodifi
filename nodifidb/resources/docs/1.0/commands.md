* [Tenancy Package Commands](#tenancy-package-commands)
* [Tenancy Additional Commands](#tenancy-additional-commands)
    * [Deleting Tenants](#tenancy-additional-commands-deleting-tenants)
    * [Importing and Exporting Tenant Databases](#tenancy-additional-commands-import-export)
* [Tenant Encryption Commands](#tenant-encryption-commands)
    * [Set Key](#tenant-encryption-commands-set-key)
    * [Add Connector](#tenant-encryption-commands-add-connector)
    * [Set SalesForce Canvas Secret](#tenant-encryption-commands-salesforce-secret)
* [Other Commands](#other-commands)
    * [Rename a column](#other-commands-rename-column)
    * [Make a Tenancy Test](#other-commands-make-test)

# Console Commands

<a name="tenancy-package-commands"></a>
## Tenancy Package Commands
The tenancy package comes with a set of `tenants:` and `tenancy:` commands. [Read more here](https://tenancyforlaravel.com/docs/v2/console-commands/) or see a list of the commands by running:
```bash
php artisan list
```
----------

<a name="tenancy-additional-commands"></a>
## Tenancy Additional Commands
In addition, we have added the following commands:

----
<a name="tenancy-additional-commands-deleting-tenants"></a>
### Deleting Tenants

1. Delete a tenant:
```bash
php artisan tenants:delete --tenants={tenant_id}
```

2. Delete a tenant and drop the tenant database:
```bash
php artisan tenants:delete --tenants={tenant_id} --database
```

----
<a name="tenancy-additional-commands-import-export"></a>
### Importing and Exporting Tenant Databases

1. Export a tenant database:
```bash
php artisan tenants:database-export --tenants={tenant_id}
```

2. List tenant databases available for import:
```bash
php artisan tenants:database-import --tenants={tenant_id} --list
```
This will output a list of previously exported databases:
```bash
+-------------------------------------------------------------------+
| Source list                                                       |
+-------------------------------------------------------------------+
| 2022_01_11_165105_dat_tenant_8f433f36-30ec-49cb-8f68-3b031698445f |
| 2022_01_11_165146_dat_tenant_8f433f36-30ec-49cb-8f68-3b031698445f |
| 2022_01_11_165430_dat_tenant_8f433f36-30ec-49cb-8f68-3b031698445f |
+-------------------------------------------------------------------+
```
When you use `tenants:database-export`, the exported database is added to this list.

3. Import a tenant database:
```bash
php artisan tenants:database-import --tenants={tenant_id} --source={source}
```
The `--source` paramater is the name of an export in the source list e.g. the command run with actual values would look something like this:
```bash
php artisan tenants:database-import --tenants=8f433f36-30ec-49cb-8f68-3b031698445f --source=2022_01_11_165105_dat_tenant_8f433f36-30ec-49cb-8f68-3b031698445f
```
The `--source` paramater is optional. If ommitted, the most recent source will be imported.


> {info}
> **KNOWN BUG**

> Sometimes you may run this command and get an error message like this:
> ```bash
> Database dat_tenant_8f433f36-30ec-49cb-8f68-3b031698445f does not exist
> ```
> If this happens, re-run the command. If the database does infact exist, the second time you run the command will be successful.

----------

<a name="tenant-encryption-commands"></a>
## Tenant Encryption Commands

<a name="tenant-encryption-commands-set-key"></a>
### Set Key

The `tenants:set-key` command is an interactive command that will prompt for the tenant from a list of all application tenants.

If the selected tenant does not yet have an encryption key set, one will be generated and persisted for it.

If the selected tenant does have an encryption key set, a new one will be generated, all existing encrypted values will be decrypted and re-encrypted with the new key, and then the tenant will be updated with the new key.

<a name="tenant-encryption-commands-tenancy-encryption-commands-add-connector"></a>
### Add Connector
The `tenants:add-connector` command is an interactive command that will prompt for the tenant, the user to associate the connector with, and the connector type to use.

In addition, you will be prompted for each of the connector's required inputs.

Lastly, the connector - along with the encrypted credentials - will be attached to the user.

> {info}
> In the event that the selected tenant does not have an encryption key, the command will exit and direct you to first set the encryption key.

<a name="#tenant-encryption-commands-salesforce-secret"></a>
### Set SalesForce Canvas Secret
Similar to the `tenants:add-connector` command, the `tenants:set-salesforce-secret` command will set or update the selected tenant's SalesForce signing secret, used for the SalesForce Canvas app.

You will be prompted for the tenant to set a secret for, then the corresponding SalesForce organisation ID and signing secret. Note that the secret input is masked on entry.

<a name="other-commands"></a>
## Other commands

<a name="other-commands-rename-column"></a>
### Rename a column
This renames a table's column and also updates the fields table. See --help option for more info.
```bash
php artisan column:rename {resource} {original_column_name(s)} {new_column_name(s)} --tenants={tenant_id}
```

<a name="other-commands-make-test"></a>
### Make a Tenancy Test
This creates a feature/unit test that's tenant ready. See --help option for more info.
```bash
php artisan make:tenancy-test {name} --unit
```

### Import Nodifi Product Bible
This command is responsible for keeping the Nodifi Product Bible up to date.

It operates by first dropping all (central) lender and lender facet records, then importing the new data from the source Google Sheet.

The document and relevant sheets are mapped in `config/product-bible.php`, with relevant values configured by environment variables within `.env`.

This task is scheduled to run daily (`app/Console/Kernel.php`), so the data is never far out of data, however, the command may be run manually as needed for more urgent changes.
```bash
php artisan sync:product-bible
```
