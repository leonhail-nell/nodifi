<?php

namespace App\JsonApi\V1\MappingResults;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'mapping-results';

    // RELATIONSHIPS

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function mapping()
    {
        return $this->belongsTo();
    }
}
