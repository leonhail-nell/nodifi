<?php

namespace App\JsonApi\V1\Themes;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'themes';

    protected function organisation()
    {
        return $this->belongsTo();
    }

    protected function groups()
    {
        return $this->hasMany();
    }
}
