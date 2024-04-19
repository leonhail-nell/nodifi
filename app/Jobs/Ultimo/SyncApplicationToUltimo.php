<?php

declare(strict_types=1);

namespace App\Jobs\Ultimo;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;

class SyncApplicationToUltimo extends UltimoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(public Application $application)
    {
    }

    public function handle(Client $salesforce): void
    {
        if (! $this->application->group->usesUltimoCrm()) {
            return;
        }

        $opportunityId = data_get($salesforce->sobjects("Opportunity/NodifiApplicationExternalID__c/{$this->application->id}"), 'Id');

        if (! $opportunityId) {
            Log::error("SyncToUltimo: Opportunity for {$this->application->id} not found.");

            return;
        }

        $salesforce->sobjects("Opportunity/{$opportunityId}", [
            'method' => 'PATCH',
            'body' => [
                'Lender__c' => $this->application->loan?->actualLender?->name,
                'Amount' => $this->application->loan?->actual_broker_commission_inc_gst,
                'NetAmountFinanced__c' => $this->application->loan?->actual_naf,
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
