<?php

namespace App\JsonApi\V1\UserPreference;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'user-preferences';

    // relationships
    protected function user()
    {
        return $this->hasOne();
    }

    protected function activeGroup()
    {
        return $this->hasOne();
    }
}
