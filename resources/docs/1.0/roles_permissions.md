# Roles and Permissions

## Roles

Roles are resources that are related to Users. They serve as containers for resource permissions. See permission matrix [here](https://docs.google.com/spreadsheets/d/1bvYxKCIzi2za0kqL0eKljMeZF1nrpEEb7CXi4RoCxj4/edit?usp=sharing).

### Adding Roles

Add a role in the `RolesTableSeeder` under the `roles()` function. Then re-run this seeder either in the commandline or tenant-admin dashboard.

```php
private function roles()
{
    /**
     * Note: Rules Prefix
     *
     * * 1	admin
     * * 2	all (tenant)
     * * 3	org (organisation)
     * * 4	group
     * * 5	registered (own/user)
     * * 6	base (all api consumers inc. guests)
     */

    return [
        ...
        [
            'id' => '5-5', // hard-coded IDs prefix-id
            'name' => 'New Role',
            'permissions' => ...
        ],
        ...

}
```

## Permissions

These are resources that either allow or deny an action(s) to a resource for a user. Actions can be `create`, `update`, `read`, or `delete`.
Permissions are used by a resource's `authorizer` which can be found in `App/JsonApi/V1/YourResource`. These authorizer classes get their functionality from a parent authorizer which is usually the `BaseAuthorizer`, do not note however that some classes use other parent authorizers (e.g. `FamAuthorizer`). See Parent Classes for more information.

### Adding Permissions

Create permission records for the resource by creating a resource permissions data file in `database/seeds/data/permissions`. Place in it appropriate directory. If you choose to create a new dir, don't forget to add that in the `PermissionsTableSeeder`'s Data Paths. Here's a sample of that data file:

```php

$resource = 'your-resource'; // should be the same as the one in models.php

return array(

    'resource' => $resource,

    // also add permission set for other levels: organisation, own, group, guest
    [
        'id'       => '1',
        'action'   => 'create',
        'level'    => 'all',
    ],
    [
        'id'       => '2',
        'action'   => 'read',
        'level'    => 'all',
    ],
    [
        'id'       => '3',
        'action'   => 'update',
        'level'    => 'all',
    ],
    [
        'id'       => '4',
        'action'   => 'delete',
        'level'    => 'all',
    ],
);
```

> {info}
> - By default, no one will have access to a resource if it doesn't have permission records
> - You can also just copy and paste one of the permission data files and change the resource.
> - When adding new action/level to a resource permission, you'll just need to update its permission data file.

---

An Authorizer usually looks like this:

```php
namespace App\JsonApi\V1\YourResource;

use App\JsonApi\V1\BaseAuthorizer;

class Authorizer extends BaseAuthorizer
{
    protected $resourceType = 'your-resource';

    // note: overwrite functions here if necessary
}

```

If your resource doesn't have an authorizer, you can just create one using the code snippet above.

## Adding Permissions to Roles

To add permission to a role, you need to provide the permission ID(s) to the role in the `RolesTableSeeder`.

```php
private function roles()
{
    return [
        ...
        [
            'id' => '5-29',
            'name' => 'Your Role',
            'permissions' => [
                // your permission IDs here
            ]
        ],
        ...

}
```

You can also utilize the Permission function `search` to find the permission you want to add to the role. See `scopeSearch` in `Permission` model.

e.g.

```php
// search(Array/String action(s), Array/String level, Array/String resource)

$permission = $this->permissions::search('read', 'guest', 'applications');
$permission = $this->permissions::search(['read', 'create'], 'own', 'loans');
```

You can then use the `RolesTableSeeder`'s  `ids()` function to get the IDs from the permission(s)

e.g.

```php
// ids(Array Permissions)

$ids = $this->ids([
    $this->permissions::search('read', 'guest', 'applications'),
    $this->permissions::search(['read', 'create'], 'own', 'loans'),
]);

// ids(Permission)

$id = $this->ids($this->permissions::search('read', 'guest', 'applications'));
```
