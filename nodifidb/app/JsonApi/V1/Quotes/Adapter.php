<?php

namespace App\JsonApi\V1\Quotes;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'quotes';

    // RELATIONSHIPS

    protected function source()
    {
        return $this->belongsTo();
    }
}
