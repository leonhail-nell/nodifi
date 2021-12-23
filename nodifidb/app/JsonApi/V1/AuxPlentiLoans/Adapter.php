<?php

namespace App\JsonApi\V1\AuxPlentiLoans;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'aux-plenti-loans';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }
    
    protected function loan()
    {
        return $this->belongsTo();
    }
    
    protected function validations()
    {
        return $this->hasMany();
    }
}
