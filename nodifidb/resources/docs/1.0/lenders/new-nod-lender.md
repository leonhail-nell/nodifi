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

> Prefix: `nod-asset`

> **Personal Lenders** are shown when the application loan product are `Unsecured`.

> Prefix: `nod-personal`

Add the new lender to the lenders config which can be found in `config\lenders.php`.
Add it inside return array with the prefix of `nod-asset` or `nod-personal`. It follows this format:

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

Add the new lender key in API consumption by following the below format:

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
> **NOTE:** Since Frontend team is the consumer, they need to update all components that call the run-quote service.

<a name="step-3"></a>

### Step 3 - Refresh Config Cache

> {warning}
> You will need to refresh the cache so that the new config will be set.

```bash
php artisan config:cache
```
