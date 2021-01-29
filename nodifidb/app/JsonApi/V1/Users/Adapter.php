<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseAdapter;
use App\User;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'users';

    protected function creating(User $user, $resource)
    {
        if (isset($resource['password'])) {
            $user->password = Hash::make($resource['password']);
        }
    }

    protected function created(User $user)
    {
        $authUser = config('auth.user');

        /**
         * note:
         * * If auth user is NOT an admin
         * * Auto: Assigns the created user 'base' role (all users are assigned this role on creation).
         * * Ignores any roles passed in payload as guests should only ever be able to create base users (e.g. applicants)
         */
        if (is_null($authUser) || !$authUser->hasRoles(['1-1']))
        {
            $user->roles()->sync([]);

            $roles = Resources::getClass('roles');
            $registeredRole = $roles::find('5-1');

            $user->roles()->save($registeredRole);
        }
    }

    protected function updating(User $user, $resource)
    {
        if (isset($resource['password'])) {
            $user->password = Hash::make($resource['password']);
        }
    }

    // relationships
    protected function createdApplications()
    {
        return $this->hasMany();
    }

    protected function applications()
    {
        return $this->hasMany();
    }

    protected function roles()
    {
        return $this->hasMany();
    }

    protected function groups()
    {
        return $this->hasMany();
    }

    protected function organisation()
    {
        return $this->belongsTo();
    }
}
