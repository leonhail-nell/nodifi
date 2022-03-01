<?php

namespace App\JsonApi\V1\Leads;

use App\Events\Lead\Created;
use App\JsonApi\V1\FamAdapter;
use App\Nodifi\Service;
use App\Nodifi\Services\SalesforceLeadToCaseService;
use App\Nodifi\Services\SalesforceLeadToLeadService;

class Adapter extends FamAdapter
{
    protected $resourceType = 'leads';

    // Relationships
    protected function application()
    {
        return $this->belongsTo();
    }

    protected function created($leads)
    {
        parent::created($leads);

        event(new Created($leads));
    }

    protected function updated($leads)
    {
        parent::updated($leads);

        Service::runMany([
            'lead@pushToSalesforce' => new SalesforceLeadToLeadService($leads),
            'case@pushToSalesforce' => new SalesforceLeadToCaseService($leads),
        ]);
    }
}
