<?php

namespace App\JsonApi\V1\Calculations;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'calculations';

    // relationships
    protected function application()
    {
        return $this->belongsTo();
    }
}
