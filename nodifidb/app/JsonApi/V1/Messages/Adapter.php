<?php

namespace App\JsonApi\V1\Messages;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'messages';

    // RELATIONSHIPS

    protected function application()
    {
        return $this->belongsTo();
    }
}
