<?php

namespace App\JsonApi\V1\UserSettings;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'user-settings';

    // RELATIONSHIPS

    protected function owner()
    {
        return $this->belongsTo();
    }
}
