<?php

namespace App\JsonApi\V1\BidLenders;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'bid-lenders';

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
