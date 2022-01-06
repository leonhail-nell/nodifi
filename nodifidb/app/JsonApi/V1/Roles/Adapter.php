<?php

namespace App\JsonApi\V1\Roles;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'roles';

    protected function users()
    {
        return $this->hasMany();
    }

    protected function assignees()
    {
        return $this->hasMany();
    }

    protected function assigners()
    {
        return $this->hasMany();
    }
}
