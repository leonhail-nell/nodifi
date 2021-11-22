<?php

namespace App\JsonApi\V1\AuxPlentiIncomes;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'aux-plenti-incomes';
    protected $hasAuxResource = 'source';

    // Relationships
    protected function source()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
