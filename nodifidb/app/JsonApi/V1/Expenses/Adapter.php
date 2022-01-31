<?php

namespace App\JsonApi\V1\Expenses;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'expenses';

    // relationships

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function businesses()
    {
        return $this->morphMany(
            $this->hasMany('businesses')
        );
    }

    protected function people()
    {
        return $this->morphMany(
            $this->hasMany('people')
        );
    }

    protected function address()
    {
        return $this->belongsTo();
    }

    protected function assets()
    {
        return $this->hasMany();
    }

    protected function liabilities()
    {
        return $this->morphMany(
            $this->hasMany('liabilities')
        );
    }

    protected function kind()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }

    protected function auxExpenses()
    {
        return $this->hasMany();
    }
}
