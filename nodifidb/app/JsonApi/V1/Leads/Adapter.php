<?php

namespace App\JsonApi\V1\Leads;

use App\Models\Application\Lead;
use App\Events\Lead\Created;
use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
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
