<?php

namespace App\JsonApi\V1\Bids;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'bids';

    // RELATIONSHIPS

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function bidLenders()
    {
        return $this->hasMany();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
