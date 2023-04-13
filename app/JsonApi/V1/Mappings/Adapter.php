<?php

namespace App\JsonApi\V1\Mappings;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'mappings';

    // RELATIONSHIPS

    protected function software()
    {
        return $this->belongsTo();
    }

    protected function mappingResults()
    {
        return $this->hasMany();
    }
}
