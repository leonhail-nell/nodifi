<?php

namespace App\JsonApi\V1\UserPreferences;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'user-preferences';

    // relationships
    protected function user()
    {
        return $this->belongsTo();
    }

    protected function activeGroup()
    {
        return $this->belongsTo();
    }
}
