<?php

namespace App\JsonApi\V1\Flows;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'flows';

    protected function steps()
    {
        return $this->hasMany();
    }

    protected function statuses()
    {
        return $this->hasMany();
    }

    protected function stepStatuses()
    {
        return $this->hasManyThrough();
    }

    protected function validationRules()
    {
        return $this->hasMany();
    }

    protected function fields()
    {
        return $this->hasMany();
    }

    protected function eventLogs()
    {
        return $this->hasMany();
    }
}
