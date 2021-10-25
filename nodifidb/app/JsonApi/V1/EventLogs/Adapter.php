<?php

namespace App\JsonApi\V1\EventLogs;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'event-logs';

    // RELATIONSHIPS

    protected function event()
    {
        return $this->belongsTo();
    }

    protected function user()
    {
        return $this->belongsTo();
    }

    protected function group()
    {
        return $this->belongsTo();
    }

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function flow()
    {
        return $this->belongsTo();
    }
}
