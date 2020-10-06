# Reference Resources

<!-- Table of Contents - right sidebar -->
- [General](#general)
- [Development](#development)

These are data that are *referenced* by other resources in the database. The reference resources are:
1. Fields
2. Kinds
3. Validation Rules
4. Visas

---

## Some notes

<a name="general"></a>

### General

1. They are only available for `GET` Requests. Not available for `POST`, `PATCH`, `DELETE`.
2. New reference records must be created through their respective seeders
   1. FieldsTableSeeder
   2. KindsTableSeeder
   3. ValidationRulesTableSeeder
   4. VisasTableSeeder (Ongoing)

    > {info} These seeders are found in `database/seeds/data/[ResourceName].php`

3. Seeder Data are arrays similar to this one:

    ```php
    return array(
       'resource' => 'addresses',
       [
           'id'          => '1',
           'name'        => 'street_number',
       ],
       [
           'id'          => '2',
           'name'        => 'street_name',
       ],
       ...
   );
    ```

    > {danger} NOTES:

    > **MUST** add new records at the *END* of the array.

    > **MUST NOT** delete items from the array

4. Reference **ID** fields are **STRINGS** with *Prefixes* (e.g. 2-10, 8-1, etc.). These prefixes can be found in `Model.php` under the `$resources` variable, the 3rd item in the array.

<a name="development"></a>

### New Reference Data Development Steps

---
#### Laravel/Eloquent Side

1. Create a migration
   > {warning} Set the ID field as string
2. Create a seeder
   1. Add seeder data per resource if applicable or
   2. Add an array data (similar to `VisasTableSeeder`)

   > {warning} Set the *id* fields
3. Create Model and Eloquent Relationships
    > {warning} Add this code ``public $incrementing = false;``
4. Add that new resource to the **models.php** config
5. Create Factory
   > {warning} Remember to add the *id* field

---
#### JSON API
---
See **[JSON API](/{{route}}/{{version}}/json_api)**

> {info} API Route must only be **readOnly()**