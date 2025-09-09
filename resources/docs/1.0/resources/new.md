# Setting up a New Resource (Non-Reference)

This contains steps on creating a new resource

<!-- Table of Contents - right sidebar -->
  - [Migration](#migration)
  - [Eloquent Model](#eloquent-model)
  - [Config](#config)
  - [Factory](#factory)

<a name="migration"></a>

## Step 1 - Migration

Create tenant migration for the new resource's database table(s) and relationship(s).

---

```bash
php artisan make:migration create_developers_table --path=database\migrations\tenant
```

Then just add the fields you need. Foreign keys must be dropped in the `down()` function before the table is dropped. Your migration may look something similar to this:

```php
...
Schema::create('developers', function (Blueprint $table) {
    $table->increments('id');
    $table->string('name', 80)->unique();
    $table->boolean('active')->default(true);
    $table->unsignedInteger('role_id');
    $table->integer('team_lead_id', 30)->nullable();
    $table->timestamps();

    $table->foreign('role_id')->references('id')->on('roles');
});

Schema::table('developers', function (Blueprint $table) {
    $table->dropForeign(['role_id']);
});
...
```

> {info}
> For more information on migration,

> See **[link](https://laravel.com/docs/6.x/migrations)**

---

> {danger}
> Table Names must be **PLURAL** and underscore delimited.
>
> For more info on table/column naming convention, see **[here](https://laravel.com/docs/6.x/eloquent#eloquent-model-conventions)**.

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
    /** @var list<string> */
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
            'teamMembers' => 'team-members',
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

Add the new resource to the model config which can be found in `App\Models\models.php`.
Add it under the `$resources` variable. It follows this format:

```php
$resources = [
  'model_path' => [
    'resource-name' => ['model_classname', 'resource_name', 'last_reference_prefix + 1']
  ]
];

// so in our example case

$resources = [
  // ...
  'App\Models\Application' => [
    // ...
    'developers' => ['Developer', 'developers', 29]
  ]
];
```

> {info}
> You usually won't need to add another `model_path`. Just add the new resource under an existing `model_path`

---

<a name="json_api"></a>

## Step 4 - JSON API

If the resource is to be exposed in an API, please refer to **[this](/{{route}}/{{version}}/json-api/resources)**

---

<a name="factory"></a>

## Step 5 - Factory (Optional for now)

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
use Tests\Concerns\FactoryHelpers as Helper;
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
