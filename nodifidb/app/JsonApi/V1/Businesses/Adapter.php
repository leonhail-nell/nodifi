<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'businesses';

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

    public function people()
    {
        return $this->hasMany();
    }

    public function businesses()
    {
        return $this->hasMany();
    }
}
