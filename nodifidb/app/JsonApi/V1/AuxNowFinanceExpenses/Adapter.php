<?php

namespace App\JsonApi\V1\AuxNowFinanceExpenses;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'aux-now-finance-expenses';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }
    
    protected function expense()
    {
        return $this->belongsTo();
    }
    
    protected function validations()
    {
        return $this->hasMany();
    }
}
