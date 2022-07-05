<?php

namespace App\JsonApi\V1\Assisters;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'assisters';

    protected function assisterSubmissions()
    {
        return $this->hasMany();
    }
}
