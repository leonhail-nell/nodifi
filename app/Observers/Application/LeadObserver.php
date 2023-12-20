<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Lead;
use App\Nodifi\Services\LeadExpandService;

class LeadObserver
{
    public function saving(Lead $lead): void
    {
        if ($lead->isDirty('should_expand') && $lead->should_expand === true && $lead->expanded !== 1) {
            (new LeadExpandService(
                data: $lead->application,
                isQueryService: false,
            ))->expandTo($lead);
        }
    }

}
