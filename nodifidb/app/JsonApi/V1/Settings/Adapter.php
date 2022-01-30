<?php

namespace App\JsonApi\V1\Settings;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'settings';

    protected function block()
    {
        return $this->belongsTo();
    }
}
