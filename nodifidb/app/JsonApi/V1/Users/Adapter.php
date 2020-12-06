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

    protected function updating(User $user, $resource)
    {
        if (isset($resource['password'])) {
            $user->password = Hash::make($resource['password']);
        }
    }

    protected function filterSelf($query)
    {
        $user = Resources::getClass($this->resourceType);

        $user::filterToRole($query);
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
