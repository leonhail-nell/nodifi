<?php

namespace App\JsonApi\V1\Loans;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'loans';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    // ! [FLEX1-569]
    // protected function businesses()
    // {
    //     return $this->hasMany();
    // }

    // protected function people()
    // {
    //     return $this->morphMany(
    //         $this->hasMany('people')
    //     );
    // }

    // protected function references()
    // {
    //     return $this->hasMany();
    // }

    protected function childParts()
    {
        return $this->hasMany();
    }

    protected function kind()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
    
    protected function auxLoans()
    {
        return $this->hasMany();
    }
}
