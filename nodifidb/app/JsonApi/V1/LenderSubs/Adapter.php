<?php

namespace App\JsonApi\V1\LenderSubs;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'lender-subs';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }
    
    protected function validations()
    {
        return $this->hasMany();
    }
}
