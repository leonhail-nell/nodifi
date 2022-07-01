<?php

namespace App\JsonApi\V1\AssisterSubmissions;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'assister-submissions';

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function assister()
    {
        return $this->belongsTo();
    }
}
