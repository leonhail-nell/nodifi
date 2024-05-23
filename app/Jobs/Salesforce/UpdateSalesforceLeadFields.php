<?php

declare(strict_types=1);

namespace App\Jobs\Salesforce;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\AssisterSubmission;
use App\Models\Flex\FlowStatus;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;

class UpdateSalesforceLeadFields implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    private readonly ?AssisterSubmission $assisterSubmission;

    public function __construct(public FlowStatus $flowStatus)
    {
        $this->assisterSubmission = $flowStatus->application->assisterSubmissions->first->isActive();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $salesforce = app('forrest.levin');

        if (is_null($this->assisterSubmission)) {
            return;
        }

        if (is_null($leadId = $this->assisterSubmission->external_reference)) {
            Log::error('Error updating salesforce lead', [
                'application' => $this->flowStatus->application->guid,
                'message' => "No lead has been created for application {$this->flowStatus->application->guid}.",
            ]);

            return;
        }

        $data = [
            'B2C_Flow_Name__c' => $this->flowStatus->flow->slug,
            'Current_Flow_Step__c' => $this->flowStatus->current_step,
            'Max_Flow_Step__c' => $this->flowStatus->highest_step,
            'Flow_Completed__c' => $this->flowStatus->completed,
            'Updated_At__c' => Date::parse($this->flowStatus->updated_at, 'Australia/Adelaide')->format('Y-m-d\TH:i:sP'),
        ];

        try {
            $salesforce->sobjects("Lead/{$leadId}", [
                'method' => 'PATCH',
                'body' => $data,
            ]);
        } catch (Exception $e) {
            Log::error('Error updating salesforce lead', [
                'data' => $data,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
