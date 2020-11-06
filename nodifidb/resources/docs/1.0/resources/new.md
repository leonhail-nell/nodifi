# Setting up a New Resource (Non-Reference)

This contains steps on creating a new resource

<!-- Table of Contents - right sidebar -->
  - [Migration](#migration)
  - [Eloquent Model](#eloquent-model)
  - [Config](#config)
  - [Factory](#factory)

<a name="migration"></a>

## Step 1 - Migration

Create migration for the new resource's database table(s) and relationship(s).

---

**(Pre-initial Deployment Process)** If the new resource is a tenant resource, add the new resource in either FAM or FLEX migration. Otherwise, please follow the Post Development process below.
- 2019_08_20_130330_create_fam_tables
- 2020_06_03_005423_create_flex_tables

```php
// Add something like this in function up()
Schema::create('developers', function (Blueprint $table) {
    $table->increments('id');
    $table->string('name', 80)->unique();
    $table->integer('team_lead_id', 30)->nullable();
    $table->boolean('active')->default(true);
    $table->unsignedInteger('role_id');
    $table->timestamps();

    $table->foreign('role_id')->references('id')->on('roles');
});

// Add something like this in function dropForeignKeys()
Schema::table('developers', function (Blueprint $table) {
    $table->dropForeign(['role_id']);
});

// Add something like this in function down()
Schema::dropIfExists('developers');
```
---
**(Post Deployment Process)** Create a new migration file for the new resource by running this in your console:

```bash
php artisan make:migration create_[resource]_table
```

Then just add the columns you need. Foreign keys must be dropped in the `down()` function before the table is dropped using code similar to this:

```php
Schema::table('developers', function (Blueprint $table) {
    $table->dropForeign(['role_id']);
});
```

> {info}
> If you're generating a migration for all tenants to use please add the following parameter to the command:
>
> `--path=database\migrations\tenant`

---

> {danger}
> Table Names must be **PLURAL** and underscore delimited.
>
> For more info on table/column naming convention, see **[here](https://tenancyforlaravel.com/docs/v2/central-app/#central-domains)**.

---

<a name="eloquent_model"></a>

## Step 2 - Eloquent Model

Create a model file in either `App\Models\Application` (for FAM) or `App\Models\Flex` (for Flex) using the command:

```bash
php artisan make:model App\Models\Application\Developer
```
---

This will generate a file like this:

```php
<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    //
}
```

---

Update the model file to look like something like this:

```php
namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    protected $fillable = [
        // add columns that can be filled here (excluding the id and timestamps fields)
        'name',
        'active',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        // Add ALL fields here and cast them to their respective types :
        // [integer, string, datetime:Y-m-d, array, object, etc.]
        'id'           => 'integer',
        'name'         => 'string',
        'active'       => 'boolean',
        'role_id'      => 'integer',
        'team_lead_id' => 'integer',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    // Remove these fields in the response payload
    static $excludeFromSchemaAttributes = [
        'active'
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'developer_id';

    /*
     * ****************************************
     ! ADD RELATIONSHIPS IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'role'        => null,
            'teamLead'    => 'team-lead',
            'teamMembers'    => 'team-members',
        ];
    }

    // Relationships

    public function role()
    {
        return $this->belongsTo('\App\Role');
    }

    public function teamLead()
    {
        return $this->belongsTo(self::class, 'lead_developer_id');
    }

    public function teamMembers()
    {
        return $this->hasMany(self::class, 'lead_developer_id');
    }

    // ---------------------------------------------

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return SELF::FOREIGN_KEY_NAME;
    }
}

```

---

<a name="config"></a>

## Step 3 - Config

Add the new resource to the model config which can be found in `App\Http\Helpers\Console\models.php`.
Add it under the `$resources` variable. It follows this format:

```php
$resources = [
  'model_path' => [
    'resource-name' => ['model_classname', 'resource_name', 'reference_prefix']
  ]
];

// so in our example case

$resources = [
  // ...
  'App\Models\Application' => [
    // ...
    'developers' => ['Developer', 'developers', null]
  ]
];
```

> {info}
> You usually won't need to add another `model_path`. Just add the new resource under an existing `model_path`

---

<a name="factory"></a>

## Step 4 - Factory

Factories are used to generate dummy data. Create a factory file using this code:

```bash
php artisan make:factory DeveloperFactory --model=Developer
```

---

It will generate a file like this:

```php
<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Developer;
use Faker\Generator as Faker;

$factory->define(Developer::class, function (Faker $faker) {
    return [
      // ...
    ];
});
```

---

Update it to something like this:

```php
<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Developer;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

$factory->define(Developer::class, function (Faker $faker) {
    return [
        'name'   => $faker->name,
        'active' => $faker->randomElement([true, false]),
    ];
});

$factory->afterMaking(Developer::class, function ($resource) {
    // Add any process you'd like to do after "making" the resource
    $resource->role()->associate(Helper::makeResource('roles'));
});

$factory->afterCreating(Developer::class, function ($resource) {
    // Add any process you'd like to do after "creating" the resource
    $resource->teamLead()->associate(Helper::makeResource('developers'));

    $resource->teamMembers()->save(Helper::makeResource('developers'));
    $resource->teamMembers()->save(Helper::makeResource('developers'));

    $resource->save();
});

```

---

<a name="json_api"></a>

## Step 4 - JSON API

If the resource is to be exposed in an API, please refer to **[this](/{{route}}/{{version}}/json-api/resources)**