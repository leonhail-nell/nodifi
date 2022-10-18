<?php

namespace App\JsonApi\V1\LenderSubmissions;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'lender-submissions';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }
    
    protected function lender()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
