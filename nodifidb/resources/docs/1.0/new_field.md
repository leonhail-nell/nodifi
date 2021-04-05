# Adding a New Field

Please follow the steps when adding a new field:

---

## Step 1

**(Pre-production)** - Add the field to one of the tables in either the FAM or Flex migrations.
1. 2019_08_20_130330_create_fam_tables
2. 2020_06_03_005423_create_flex_tables

**(Post-production)** - Create a migration file to add the field. Run the code below to create migration file:

```bash
php artisan make:migration add_field_to_table
```

See **[here](https://laravel.com/docs/6.x/migrations#creating-columns)** for more information.

---

## Step 2

Add the field to the resource's model file, in the `$fillable` (if applicable) and `$casts` variables.

---

## Step 3

Add the field to the Resource Field file (located in `database/seeds/data/fields/`)

> {info}
> Please note the *dos* and *donts* **[here](/{{route}}/{{version}}/reference_resource#general)**

---

## Step 4

Add the field in the resource's factory file (located in `database/factories`)

---

## Step 5

Update the Resource API Documention (located in `resources/views/api-docs/resources/{resource_name}`.)

Update the following files:

1. `patch-request.json`
2. `post-request.json`
3. `response-one.json`

---

## Optional Steps

### Picklist fields

1. Please add the picklist items here (`config/values.php`). It should like this:

```php
'picklist_name' => [
    'item1',
    'item2',
    // ...
]
```

2. Please add a validation rule in its validation data file (located here `database/seeds/data/validators/`). The rule should look like this:

```php
[
   "id" => "[must follow the last id in the array]",
   "resource" => $resource,
   "active" => 1,
   "strict" => "1",
   "level" => "field",
   // model prefix can be found in model.php and field_id in the resource's field file
   "field_id" => "[model_prefix]-[field_id]",
   "validator" => "Laravel",
   "data" => [
        // these are items you added in the previous step
        "rule" => "in:" . implode(',', config('values.picklist_name'))
   ]
],
```