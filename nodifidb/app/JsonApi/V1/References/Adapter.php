<?php

namespace App\JsonApi\V1\References;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'references';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function address()
    {
        return $this->belongsTo();
    }

    protected function person()
    {
        return $this->belongsTo();
    }

    protected function parentLoans()
    {
        return $this->morphMany(
            $this->hasMany('parentLoans')
        );
    }

    protected function kind()
    {
        return $this->belongsTo();
    }
}
