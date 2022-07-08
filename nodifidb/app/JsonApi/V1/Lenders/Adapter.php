<?php

namespace App\JsonApi\V1\Lenders;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'lenders';

    // RELATIONSHIPS

    protected function lenderQuoteAlgorithms()
    {
        return $this->hasMany();
    }
    
    protected function lenderSubmissions()
    {
        return $this->hasMany();
    }
}
