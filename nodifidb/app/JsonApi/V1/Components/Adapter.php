<?php

namespace App\JsonApi\V1\Components;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'components';

    protected function blocks()
    {
        return $this->hasMany();
    }
}
