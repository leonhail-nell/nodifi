<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'people';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function addresses()
    {
        return $this->hasMany();
    }

    protected function incomes()
    {
        return $this->hasMany();
    }

    protected function assets()
    {
        return $this->hasMany();
    }

    protected function liabilities()
    {
        return $this->hasMany();
    }

    protected function expenses()
    {
        return $this->hasMany();
    }

    protected function occupancies()
    {
        return $this->hasMany();
    }

    protected function references()
    {
        return $this->hasMany();
    }

    // ! [FLEX1-569]
    // protected function parentBusinesses()
    // {
    //     return $this->morphMany(
    //         $this->hasMany('parentBusinesses')
    //     );
    // }

    // protected function parentLoans()
    // {
    //     return $this->morphMany(
    //         $this->hasMany('parentLoans')
    //     );
    // }

    protected function parentParts()
    {
        return $this->hasMany();
    }

    public function kind()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
