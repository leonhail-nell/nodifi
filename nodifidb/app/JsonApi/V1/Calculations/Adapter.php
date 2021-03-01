<?php

namespace App\JsonApi\V1\Calculations;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'calculations';

    // relationships
    protected function application()
    {
        return $this->belongsTo();
    }
}
