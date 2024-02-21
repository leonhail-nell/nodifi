<?php

declare(strict_types=1);

namespace App\Jobs\Salesforce;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\AssisterSubmission;
use App\Models\Flex\FlowStatus;
use App\Nodifi\Salesforce\SalesforceException;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;
use RuntimeException;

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

        throw_if(is_null($leadId = $this->assisterSubmission->external_reference), new RuntimeException(
            "No lead has been created for application {$this->flowStatus->application->guid}."
        ));

        try {
            $salesforce->sobjects("Lead/{$leadId}", [
                'method' => 'PUT',
                'body' => [
                    'B2C_Flow_Name__c' => $this->flowStatus->flow->slug,
                    'Current_Flow_Step__c' => $this->flowStatus->current_step,
                    'Max_Flow_Step__c' => $this->flowStatus->highest_step,
                    'Flow_Completed__c' => $this->flowStatus->completed,
                    'Updated_At__c' => Date::parse($this->flowStatus->updated_at)->toDateTimeString(),
                ],
            ]);
        } catch (Exception $e) {
            throw SalesforceException::unableToUpdateLead(
                $e->getMessage(), $leadId, $this->assisterSubmission->application
            );
        }
    }
}
