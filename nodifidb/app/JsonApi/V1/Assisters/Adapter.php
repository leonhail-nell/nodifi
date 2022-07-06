<?php

namespace App\JsonApi\V1\Assisters;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'assisters';

    protected function assisterSubmissions()
    {
        return $this->hasMany();
    }
}
