<?php

namespace App\JsonApi\V1\AuxPlentiLoans;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'aux-plenti-loans';
    protected $hasAuxResource = 'source';

    // Relationships
    protected function source()
    {
        return $this->belongsTo();
    }
    
    protected function validations()
    {
        return $this->hasMany();
    }
}
