<?php

namespace App\JsonApi\V1\Leads;

use App\JsonApi\V1\BaseAdapter;
use App\Models\Application\Lead;
use App\Events\Lead\Created;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'leads';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function created(Lead $leads)
    {

        event(new Created($leads, $leads->createdEvent()));
       
    }
}
