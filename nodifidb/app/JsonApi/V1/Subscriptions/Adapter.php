<?php

namespace App\JsonApi\V1\Subscriptions;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'subscriptions';

    protected function blocks()
    {
        return $this->hasMany();
    }
}
