<?php

namespace App\JsonApi\V1\Spaces;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'spaces';

    protected function blocks()
    {
        return $this->hasMany();
    }

    protected function layouts()
    {
        return $this->hasMany();
    }
}
