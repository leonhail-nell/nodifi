<?php

namespace App\JsonApi\V1\Layouts;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'layouts';

    protected function steps()
    {
        return $this->hasMany();
    }

    protected function spaces()
    {
        return $this->hasMany();
    }
}
