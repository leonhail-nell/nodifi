<?php

namespace App\JsonApi\V1\Occupancies;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'occupancies';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function address()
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
