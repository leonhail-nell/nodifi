<?php

namespace App\Jobs\Salesforce;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\SalesforceDataController;
use App\Nodifi\Services\MappingService;

class ScenarioCompleted implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $application, $sub, $leads;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($leads)
    {
        $this->leads = $leads;
        $this->application = $leads->application;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        $application = $this->application;
        $this->leads = $this->application->leads;

        // create or update subs first
        $application->sub()->updateOrCreate(
            [
                'application_id'   => $application->id
            ]
        );

        $this->sub = $application->sub;

        $mappinggService = new MappingService([$application,['1-5']]); // 1-5 is for the scenario case data mapping
        $mappinggService->runProcess();

        $mappingResults = $this->application->mappingResults()->get();

        foreach ($mappingResults as $result) {

            //lead data
            if ($result->mapping_id == "1-5") {
                $caseDataJSON = $result->output;
            }

        }

        try {

            $caseDataJSON = json_decode($caseDataJSON, true);

            $salesforce = new SalesforceDataController();

            $sf_object_id = $salesforce->insertSalesforceObj('Case', $caseDataJSON, $application->id);
            Log::info('Created Case Record for Scenario. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_object_id);

            if ($sf_object_id) {

                $feSubmissionData = $this->getFrontendSubmissionMapping($sf_object_id);
                $sf_fe_submission_id  = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, $application->id);
                Log::info('Created FE Submission Record. Application ID: ' . $application->id . ', SF Object ID: ' . $sf_fe_submission_id);
            }

            $this->sub->sf_scenario_id = $sf_object_id;
            $this->sub->save();
            Log::info('Updated Sub Record. Subs ID: ' . $this->sub->id . ', SF Object ID: ' . $sf_object_id);

        } catch (\Throwable $ex) {

            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
        }
    }

    public function getFrontendSubmissionMapping($sf_object_id)
    {

        date_default_timezone_set('Australia/Adelaide');
        $created_at =  (!empty($this->application->getCreatedAttribute())) ? date('Y-m-d\TH:i:sP', strtotime($this->application->getCreatedAttribute())) : null;
        $updated_at =  (!empty($this->application->getUpdatedAttribute())) ? date('Y-m-d\TH:i:sP', strtotime($this->application->getUpdatedAttribute())) : null;

        return [
            "Channel__c"                =>      Helpers::getChannel(),
            "FE_Integration_Error__c"   =>      empty($sf_object_id) ? true : false,
            "GUID__c"                   =>      $this->application->guid,
            "Frontend_Record_ID__c"     =>      $this->application->id,
            "Frontend_Created_At__c"    =>      $created_at ?? null,
            "Frontend_Updated_At__c"    =>      $updated_at ?? null,
            "OwnerId"                   =>      "0056F000005zVKZQA2",
            "RecordTypeId"              =>      "0126F000000vOIVQA2",
            "NV2_User_ID__c"            =>      (!empty(Auth::user())) ? Auth::user()->id : null,
            "NV2_Application_ID__c"     =>      $this->application->id,
            "NV2_Flow_ID__c"            =>      $this->flow->id ?? null,
            "NV2_Flow_Name__c"          =>      $this->flow->slug ?? null,
            "NV2_Flow_Description__c"   =>      $this->flow->description ?? null,
            "NV2_Sub_ID__c"             =>      $this->sub->id ?? null
        ];
    }

}
?>