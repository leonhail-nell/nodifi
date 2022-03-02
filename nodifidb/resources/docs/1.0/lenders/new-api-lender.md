# Adding New API Lender

<!-- Table of Contents - right sidebar -->
  - [API Lenders](#nod-lenders)
  - [Mapping](#step-1)
  - [Config](#step-2)
  - [Payload](#step-3)
  - [Config Cache](#step-4)

<a name="nod-lenders"></a>

## API Lenders

API Lenders are the lenders that are using its own API

<a name="step-1"></a>

### Step 1 - Mapping

Map the lender API request payload fields to the this **[sheet](https://docs.google.com/spreadsheets/d/11OZx9uWwTWzRgnGHHh7SgfgCnrOCvh-cEjfFjZf6TWg/edit#gid=1703111321)** 

> {info}
> You may contact the Lender API Developers to seek some assistance regarding their fields, terms and validations.

<a name="step-2"></a>

### Step 2 - Create Classes, Traits, Enum and Config

> {warning}
> Under Construction.

<a name="step-3"></a>

### Step 3 - Payload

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
> **NOTE:** `lender-key-name` is the lender key generated in Step 2.

<a name="step-4"></a>
### Step 4 - Payload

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

<a name="step-5"></a>

### Step 5 - Refresh Config Cache

You will need to refresh the cache so that the new config will be set.

```bash
php artisan config:cache
```