<?php

namespace App\JsonApi\V1\Leads;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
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
