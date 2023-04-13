<?php

namespace App\JsonApi\V1\LenderQuoteAlgorithms;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'lender-quote-algorithms';

    // RELATIONSHIPS

    protected function lender()
    {
        return $this->belongsTo();
    }
}
