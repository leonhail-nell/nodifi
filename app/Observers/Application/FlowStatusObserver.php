<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Jobs\Salesforce\UpdateSalesforceLeadFields;
use App\Models\Flex\FlowStatus;

class FlowStatusObserver
{
    public function updated(FlowStatus $flowStatus): void
    {
        if ($flowStatus->flow->isB2CFlow()) {
            UpdateSalesforceLeadFields::dispatch($flowStatus);
        }
    }
}
