<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use Omniphx\Forrest\Exceptions\SalesforceException;

class SyncApplicationToNodifiCrm extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public Application $application) {}

    public function handle(Client $salesforce): void
    {
        if (! $this->application->group->usesNodifiCrm()) {
            return;
        }

        try {
            $opportunityId = data_get($salesforce->sobjects("Opportunity/NodifiApplicationExternalID__c/{$this->application->id}"), 'Id');
        } catch (SalesforceException $salesforceException) {
            $salesforceException->getCode() === Response::HTTP_NOT_FOUND
                ? $opportunityId = null
                : throw $salesforceException;
        }

        if (! $opportunityId) {
            Log::info("Opportunity for {$this->application->id} not found.");

            return;
        }

        $body = [
            'Lender__c' => $this->application->loan?->actualLender?->name,
            'Amount' => $this->application->loan?->total_commissions->toDecimal(),
            'NetAmountFinanced__c' => $this->application->loan?->actual_total_amount_financed,
            'StageName' => $this->application->status?->value,
            'SubStage__c' => $this->mapStageToSubStage($this->application->stage)?->value,
            'SettlementDate__c' => $this->application->settlement_date?->format('Y-m-d'),
            'LoanTerm__c' => $this->application->loan->actual_term_months,
            'BalloonAmount__c' => $this->application->loan?->actual_balloon,
            'ApprovalDate__c' => $this->application->approval_date?->format('Y-m-d'),
        ];

        $salesforce->sobjects("Opportunity/{$opportunityId}", [
            'method' => 'PATCH',
            'body' => $body,
        ]);
    }

    private function mapStageToSubStage(?ApplicationStage $status): ?ApplicationStage
    {
        return match ($status) {
            ApplicationStage::won() => ApplicationStage::closedWon(),
            default => $status,
        };
    }
}
