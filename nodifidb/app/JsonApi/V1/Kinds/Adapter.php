<?php

namespace App\JsonApi\V1\Kinds;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'kinds';

    // Relationships

    protected function children()
    {
        return $this->hasMany();
    }

    protected function parent()
    {
        return $this->belongsTo();
    }

}
