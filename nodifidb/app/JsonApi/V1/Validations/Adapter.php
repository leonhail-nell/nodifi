<?php

namespace App\JsonApi\V1\Validations;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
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

    protected function record()
    {
        return $this->belongsTo('validatable');
    }
}
