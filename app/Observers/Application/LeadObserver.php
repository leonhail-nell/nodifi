<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Lead;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Services\LeadExpandService;

class LeadObserver
{
    public function saving(Lead $lead): void
    {
        if (! $lead->person_1_part) {

            $lead->person_1_part = match ($lead->application_type) {
                'Commercial - Company' => Part::director()->value,
                'Commercial - Partnership' => Part::partner()->value,
                'Commercial - PAYG Chattel Mortgage' => Part::applicant()->value,
                'Commercial - Sole Trader' => Part::applicant()->value,
                'Commercial - Trust - Individual - Trustee' => Part::trustee()->value,
                'Commercial - Trust - Company - Trustee' => Part::director()->value,
                default => null
            };
        }

        if ($lead->isDirty('should_expand') && $lead->should_expand === true && $lead->expanded !== 1) {
            (new LeadExpandService(
                data: $lead->application,
                isQueryService: false,
            ))->expandTo($lead);

            $lead->application->setRelation(
                'calculation',
                CalculationEngine::calculateValuesInApplication($lead->application),
            );
        }

    }

}
