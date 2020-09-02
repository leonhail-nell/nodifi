<?php

namespace App\JsonApi\V1\ValidationRules;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'validation-rules';

    // relationships
    protected function validations()
    {
        return $this->hasMany();
    }

    // relationships
    protected function field()
    {
        return $this->belongsTo();
    }

    // relationships
    protected function flows()
    {
        return $this->hasMany();
    }
}
