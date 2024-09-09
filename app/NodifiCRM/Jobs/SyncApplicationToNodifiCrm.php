<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;

class SyncApplicationToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(public Application $application) {}

    public function handle(Client $salesforce): void
    {
        if (! $this->application->group->usesNodifiCrm()) {
            return;
        }

        $opportunityId = data_get($salesforce->sobjects("Opportunity/NodifiApplicationExternalID__c/{$this->application->id}"), 'Id');

        if (! $opportunityId) {
            Log::error("Opportunity for {$this->application->id} not found.");

            return;
        }

        $salesforce->sobjects("Opportunity/{$opportunityId}", [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => $this->application->loan?->actualLender?->name,
                'Amount' => $this->application->loan?->total_commissions->toDecimal(),
                'NetAmountFinanced__c' => $this->application->loan?->actual_total_amount_financed,
                'StageName' => $this->application->status?->value,
                'SubStage__c' => $this->application->stage?->value,
                'SettlementDate__c' => $this->application->settlement_date?->format('Y-m-d'),
                'LoanTerm__c' => $this->application->loan->actual_term_months,
                'BalloonAmount__c' => $this->application->loan?->actual_balloon,
                'ApprovalDate__c' => $this->application->approval_date?->format('Y-m-d'),
            ],
        ]);
    }
}
