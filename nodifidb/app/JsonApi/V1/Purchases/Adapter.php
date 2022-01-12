<?php

namespace App\JsonApi\V1\Purchases;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'purchases';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function kind()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
