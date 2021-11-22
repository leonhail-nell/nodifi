<?php

namespace App\JsonApi\V1\Events;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'events';

    // RELATIONSHIPS

    protected function eventLogs()
    {
        return $this->hasMany();
    }
}
