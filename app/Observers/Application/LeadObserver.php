<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Lead;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Services\LeadExpandService;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use App\PositiveSalaryPackaging\Jobs\PushLeadToPSP;

class LeadObserver
{
    public function created(Lead $lead): void
    {
        $this->routeLeadToCrm($lead);

        if (($group = $lead->application?->groupOrFail())?->usesOriginationPlatform() || $group?->can_access_new_crm) {
            $lead->update([
                'should_expand' => true,
            ]);
        }
    }

    public function saving(Lead $lead): void
    {
        if (! $lead->person_1_part && $lead->application_type) {
            $lead->person_1_part = match (true) {
                $lead->application_type->isCommercialCompany() => Part::director()->value,
                $lead->application_type->isCommercialPartnership() => Part::partner()->value,
                $lead->application_type->isCommercialPAYGChattelMortgage() => Part::applicant()->value,
                $lead->application_type->isCommercialSoleTrader() => Part::applicant()->value,
                $lead->application_type->isCommercialTrustIndividualTrustee() => Part::trustee()->value,
                $lead->application_type->isCommercialTrustCompanyTrustee() => Part::director()->value,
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

    private function routeLeadToCrm(Lead $lead): void
    {
        defer(fn () => match (true) {
            $lead->application?->group?->usesPsp() => PushLeadToPSP::dispatch($lead),
            $lead->form?->isMyCrmTickFlick() || $lead->form?->isMyCrmCoPilot() => null,
            $lead->application?->group?->usesNodifiCrm() => PushLeadToNodifiCrm::dispatch($lead),
            default => null,
        });
    }
}
