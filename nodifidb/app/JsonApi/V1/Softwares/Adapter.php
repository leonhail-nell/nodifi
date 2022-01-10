<?php

namespace App\JsonApi\V1\Softwares;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'softwares';

    // RELATIONSHIPS

    protected function mappings()
    {
        return $this->hasMany();
    }
}
