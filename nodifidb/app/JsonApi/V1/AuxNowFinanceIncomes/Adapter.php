<?php

namespace App\JsonApi\V1\AuxNowFinanceIncomes;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'aux-now-finance-incomes';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }
    
    protected function income()
    {
        return $this->belongsTo();
    }
    
    protected function validations()
    {
        return $this->hasMany();
    }
}
