<?php

namespace App\JsonApi\V1\BidLenders;

use App\JsonApi\V1\FamAdapter;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;

class Adapter extends FamAdapter
{
    protected $resourceType = 'bid-lenders';
    protected $appRelationship = 'bid';

    // RELATIONSHIPS

    // protected function application()
    // {
    //     return $this->belongsTo();
    // }

    protected function bid()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
