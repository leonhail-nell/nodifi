<?php

namespace App\JsonApi\V1\Fields;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'fields';

    protected function validations()
    {
        return $this->hasMany();
    }

    protected function validationRules()
    {
        return $this->hasMany();
    }

    protected function flows()
    {
        return $this->hasMany();
    }
}
