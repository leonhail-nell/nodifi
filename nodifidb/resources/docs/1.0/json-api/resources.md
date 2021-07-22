# Resources
##### JSON API / Resources

## Creating a New Resource

If the model and table don't already exist, you will need to create them before you can create the resource. See **[here](/{{route}}/{{version}}/resources/new)**. If they do already exist, you can skip ahead to the **New Resource** section.

## New Resource

1. Add resource to API Route. It should look something similar to this:

---

```php
JsonApi::register('v1')->middleware('debug')->defaultController('JsonApiController')->routes(function ($api, $router)
{

   ...

   $api->resource('developers')->relationships(function ($relation) {
      $relation->hasOne('role');
      $relation->hasOne('team-lead');
      $relation->hasMany('team-members');
   })

   ...
}
```

> {info}
> For more information on the routes, see **[here](https://laravel-json-api.readthedocs.io/en/latest/basics/routing/)**

---

2. Add resource to config - `json-api-v1.php`

---

```php
<?php

return [
   ...
   'resources' => [
      ...
      'developers' => \App\Models\Application\Developer::class,
      ...
   ],
   ...
];
```

---

3. Create files `Schema`, `Adapter`, `Validator`, `Authorizer`. Just copy over one of the resources and update.

> {info}
> For more information on these, see the following:
> - [Schemas](https://laravel-json-api.readthedocs.io/en/latest/basics/schemas/)
> - [Adapters](https://laravel-json-api.readthedocs.io/en/latest/basics/adapters/)
> - [Validators](https://laravel-json-api.readthedocs.io/en/latest/basics/validators/)
> - [Authorizers](https://laravel-json-api.readthedocs.io/en/latest/basics/security/)
