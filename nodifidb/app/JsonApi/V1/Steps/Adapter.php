<?php

namespace App\JsonApi\V1\Steps;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'steps';

    protected function blocks()
    {
        return $this->hasMany();
    }

    protected function flow()
    {
        return $this->belongsTo();
    }

    protected function layout()
    {
        return $this->belongsTo();
    }

    protected function statuses()
    {
        return $this->hasMany();
    }
}
