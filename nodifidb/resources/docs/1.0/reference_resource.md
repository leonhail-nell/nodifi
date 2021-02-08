# Reference Resources

<!-- Table of Contents - right sidebar -->
- [General](#general)
- [Development](#development)

These resources are static sets of seeded data. They are not user generated records. They are *referenced* by other resources in the database, both at seed-time and by user generated records. The reference resources are:
1. Fields
2. Kinds
3. Validation Rules
4. Visas
5. Organisations
6. Themes
7. Roles

> {danger} Once seeded on production, reference data records **MUST NOT** ever change ids or be removed. Doing so will break the relationships with the other records referencing them.

---

## Some notes

<a name="general"></a>

### General

1. They are only available for `GET` Requests. Not available for `POST`, `PATCH`, `DELETE`.
2. New reference records must be created through their respective seeders
   1. FieldsTableSeeder
   2. KindsTableSeeder
   3. ValidationRulesTableSeeder
   4. VisasTableSeeder
   5. OrganisationsTableSeeder
   6. ThemesTableSeeder
   7. RolesTableSeeder

    > {info} The data for these seeders is found in either `database/seeds/data/[ResourceName].php` or in the seeder file itself.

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
    ### DO:

    > {success}

    > **DO** add new records to the *END* of the array and manually increment the id.

    ### DO NOT:

    > {danger}

    > **DO NOT** remove existing records from the array

    > **DO NOT** change ids of existing records in the array

    > **DO NOT** insert new records *BEFORE* or *IN BETWEEN* existing records in the array. While this won't technically break anything (provided the ids are still unique) it disorganises the file . Records should be kept in sequence of their manually hardcoded ids.



4. As evident in the above code example, the `id` values are hardcoded as strings or integers in the seeder file. They are not auto incremented. For string ids, when the seeder runs, it will prefix these `id` with the resources prefix, so the end result that is seeded into the database takes a hyphenated format of `{resource prefix}-{record id in seeder}`(e.g. 2-10, 8-1, etc.). These prefixes can be found in `Model.php` under the `$resources` variable, the 3rd item in the array.

5. When adding new records, as mentioned above, append them as new elements to the end of the existing arrays and manually adjust the `id`. For the prefixed string ids, the `id`'s must be unique within their own resource (file), but due to the prefixing, they do not need to be unique against other resource seeders e.g. record `id` 1 in **assets** seeder will seed to id **10-1**, so it wont clash with record `id` 1 in **addresses** seeder which will seed to id **8-1**.


<a name="development"></a>

### New Reference Data Development Steps

---
#### Laravel/Eloquent Side

1. Create a migration
   > {warning} Set the ID field as string (if prefixes are required) or integer if not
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