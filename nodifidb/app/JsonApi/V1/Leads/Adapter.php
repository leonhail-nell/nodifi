<?php

namespace App\JsonApi\V1\Leads;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'leads';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function kind()
    {
        return $this->belongsTo();
    }
}
