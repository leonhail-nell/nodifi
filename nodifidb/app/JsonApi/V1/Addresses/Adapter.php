<?php

namespace App\JsonApi\V1\Addresses;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'addresses';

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

    protected function assets()
    {
        return $this->hasMany();
    }

    protected function expenses()
    {
        return $this->hasMany();
    }

    protected function incomes()
    {
        return $this->hasMany();
    }

    protected function location()
    {
        return $this->belongsTo();
    }

    protected function occupancies()
    {
        return $this->hasMany();
    }

    protected function references()
    {
        return $this->hasMany();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
