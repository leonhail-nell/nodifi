<?php

namespace App\JsonApi\V1\Liabilities;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'liabilities';

    // Relationships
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

    protected function assets()
    {
        return $this->hasMany();
    }

    protected function expenses()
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
}
