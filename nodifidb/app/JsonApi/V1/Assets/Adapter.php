<?php

namespace App\JsonApi\V1\Assets;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'assets';

    // RELATIONSHIPS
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

    protected function incomes()
    {
        return $this->morphMany(
            $this->hasMany('incomes')
        );
    }

    protected function liabilities()
    {
        return $this->morphMany(
            $this->hasMany('liabilities')
        );
    }

    protected function expenses()
    {
        return $this->morphMany(
            $this->hasMany('expenses')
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
}
