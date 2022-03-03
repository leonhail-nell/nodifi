# Adding New NOD Lender

<!-- Table of Contents - right sidebar -->
  - [NOD Lenders](#nod-lenders)
  - [Config](#step-1)
  - [Payload](#step-2)
  - [Config Cache](#step-3)

<a name="nod-lenders"></a>

## NOD Lenders

NOD Lenders are the lenders that can be controlled by the old NOD site (`plsapp` repo)

<a name="step-1"></a>

### Step 1 - Config

NOD Lenders have two types configuration depending on the **application loan product**

> {info}
> **Asset Lenders** are shown when the application loan product are `Consumer` or `Commercial`.

> Prefix: `nod-asset-`

> **Personal Lenders** are shown when the application loan product are `Unsecured`.

> Prefix: `nod-personal-`

Add the new lender to the lenders config which can be found in `config\lenders.php`.
Add it inside return array with the prefix of `nod-asset-` or `nod-personal-`. It follows this format:

> {info}
> lender-key-name => ['lender-logo','Lender Name','ClassName']

> **NOTE:** `ClassName` is only required to all api-* lender keys

```php

// so since its for the NOD Lenders, no need to put class name

return [
    ...
    
    'nod-asset-lender-name'   => ['lender-logo-name', 'Lender Name', ''],
    
    ...
];

```

<a name="step-2"></a>

### Step 2 - Payload

Ask the FE to add the new NOD lender to the payload of all component that are calling the `run-quote` endpoint. It follows this format:

```json
{
    "data": {
        "type": "resource-name",
        "id": "resource_id",
        "attributes": {}
    },
    "meta": {
        "service": {
            "data": {
                "lenders": {
                    ...
                    "lender-key-name": {
                        "include": "Yes"
                    }
                    ...
                }
            }
        }
    }
}
```

> {info}
> **NOTE:** `lender-key-name` is the lender key you put in Step 1.

<a name="step-3"></a>

### Step 3 - Refresh Config Cache

> {warning}
> You will need to refresh the cache so that the new config will be set.

```bash
php artisan config:cache
```
