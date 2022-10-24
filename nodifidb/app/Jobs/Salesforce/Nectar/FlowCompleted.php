<?php

namespace App\Jobs\Salesforce\Nectar;

use App\Events\Application\Submitted as AppSubmitted;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\SalesforcePush;
use App\Traits\EmailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Throwable;

class FlowCompleted extends SalesforcePush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, EmailData;

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            
            $salesforceData = $this->map();

            $sfOpportunity = $this->salesforce->fetchOpportunity($salesforceData);

            if(!in_array(data_get($sfOpportunity,'0.StageName'), ['Closed Lost', 'Closed Won']) && $sfOpportunity){

                $sfOpportunityId = data_get($sfOpportunity,'0.Id');

                $salesforceData = Arr::except($salesforceData, ['StageName', 'Sub_Stage__c']);

                $this->salesforce->updateSalesforceObj('Opportunity', array_merge(['Id' => $sfOpportunityId], $salesforceData), $this->application);

            }else{

                $sfOpportunityId = $this->salesforce->insertSalesforceObj('Opportunity', $salesforceData, $this->application);
            }

            $this->success($sfOpportunityId, 'Opportunity');

            event(new AppSubmitted($this->application, $this->auth, ['ip' => $this->ip, 'flow' => $this->flow, 'client' => $this->client]));

        } catch (Throwable $e) {

            $this->failed('Opportunity');
            
            Log::error('Salesforce data push failed', [
                'error' => $e->getMessage(),
                'application' => $this->application->id,
            ]);
        }
    }

    private function map()
    {
        return [
            'Name' => $this->application->calculation->application_name,
            'Required_Loan_Amount__c' => $this->application->loan->requested_required_loan_amount ?? 0,
            'Application_Type__c' => $this->application->calculation->application_type->toNectar(),
            'Loan_Type__c' => $this->application->calculation->app_loan_type->toNectar(),
            'Nodifi_Application_GUID__c' => $this->application->guid,
            'Nodifi_Application_ID__c' => $this->application->id,
            'RecordTypeId' => config("salesforce.{$this->assister->value}.recordtypes.opportunity"),
            'StageName' => ApplicationStatus::review()->value,
            'Sub_Stage__c' => ApplicationStage::quoteRequired()->value,
            'CloseDate' => Date::now()->toDateString(),
        ];
    }

}