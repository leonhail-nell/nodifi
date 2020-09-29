<?php

namespace App\JsonApi\V1\Parts;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'parts';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function kind()
    {
        return $this->belongsTo();
    }

    protected function parent()
    {
        return $this->belongsTo();
    }

    protected function child()
    {
        return $this->belongsTo();
    }

    protected function validations()
    {
        return $this->hasMany();
    }
}
