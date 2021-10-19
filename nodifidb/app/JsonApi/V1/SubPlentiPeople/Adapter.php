<?php

namespace App\JsonApi\V1\SubPlentiPeople;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'sub-plenti-people';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function person()
    {
        return $this->belongsTo();
    }


    protected function validations()
    {
        return $this->hasMany();
    }
}
