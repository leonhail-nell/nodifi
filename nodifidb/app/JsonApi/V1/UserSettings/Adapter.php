<?php

namespace App\JsonApi\V1\UserSettings;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'user-settings';

    // RELATIONSHIPS

    protected function owner()
    {
        return $this->belongsTo();
    }
}
