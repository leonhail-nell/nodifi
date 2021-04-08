<?php

namespace App\JsonApi\V1\Leads;

use App\Models\Application\Lead;
use App\Events\Lead\Created;
use App\JsonApi\V1\FamAdapter;
use App\Http\Helpers\Nodifi\ExpandLeadToFullAppHelpers;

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

    protected function updated($record, $resource)
    {
        $this->expand($record);
    }

    private function expand($record)
    {
        $expand_input = config('lead.expand');

        if (!isset($expand_input)) return;

        ExpandLeadToFullAppHelpers::expandTo($expand_input, $record);
    }
}
