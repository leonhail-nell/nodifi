<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseAdapter;
use App\User;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Hash;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'users';

    // custom filter function
    protected function filter($query, Collection $filters)
    {
        $resources = new Resources();
        $query = $resources->groupedResult($query, new User());

        parent::filter($query, $filters);
    }

    // process
    protected function createRecord(ResourceObject $resource)
    {
        $resourceHelper = new Resources();
        $resourceHelper->validateGroup($resource);

        return parent::createRecord($resource);
    }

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

    // relationships
    protected function applications()
    {
        return $this->hasMany();
    }

    protected function role()
    {
        return $this->belongsTo();
    }

    protected function groups()
    {
        return $this->hasMany();
    }

    protected function organisation()
    {
        return $this->hasOne();
    }
}
