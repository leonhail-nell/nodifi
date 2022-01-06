<?php

namespace App\JsonApi\V1\Blocks;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'blocks';

    protected function settings()
    {
        return $this->hasMany();
    }

    protected function step()
    {
        return $this->belongsTo();
    }

    protected function component()
    {
        return $this->belongsTo();
    }

    protected function space()
    {
        return $this->belongsTo();
    }

    protected function subscriptions()
    {
        return $this->hasMany();
    }
}
