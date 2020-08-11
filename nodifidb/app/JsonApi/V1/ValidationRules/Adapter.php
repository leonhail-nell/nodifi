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
}
