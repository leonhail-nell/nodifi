<?php

namespace App\JsonApi\V1\BidLenders;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'bid-lenders';

    protected $hasAppThrough = 'bid';

    // RELATIONSHIPS

    protected function bid()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
