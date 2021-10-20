<?php

namespace App\JsonApi\V1\Validations;

use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'validations';

    // relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function validationRule()
    {
        return $this->belongsTo();
    }

    protected function field()
    {
        return $this->belongsTo();
    }

    protected function validatable()
    {
        return $this->belongsTo();
    }
}
