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
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;
use App\Nodifi\Services\MappingService;

class TicknFlickCompleted implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $application, $flow, $unbounce, $sub, $leads;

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

        // * Commenting this as subs is created in POST application
        /*$application->sub()->updateOrCreate(
            [
                'application_id'   => $application->id
            ]
        );*/

        $this->sub = $application->sub;

        $mappinggService = new MappingService([$application, ['1-6','1-7']]);
        $mappinggService->runProcess();

        $mappingResults = $this->application->mappingResults()->get();

        foreach ($mappingResults as $result) {

            //lead data
            if ($result->mapping_id == "1-6") {
                $leadDataJSON = $result->output;
            }

            //related lead data
            if ($result->mapping_id == "1-7") {
                $RelatedDataJSON = $result->output;
            }

        }

        try {

            $leadData = [

                'Lead_Data__c'         =>   $leadDataJSON,
                'Lead_Related_Data__c' =>   $RelatedDataJSON,

            ];

            $leadDataJSON = json_decode($leadDataJSON, true);

            $salesforce = new SalesforceDataController();
            $lead = $salesforce->fetchLead($leadDataJSON);

            if (empty($lead)) {

                // * Insert Lead -------------------------------------------------------------------------------------------------------------------

                $sf_object_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, $application->id);
                Log::info('Created Lead Record. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_object_id);

                // $sf_object_id = "00Q2O000001TChQUAW";

                if ($sf_object_id) {

                    $this->sub->application_number = $salesforce->fetchLeadEnquiryNumber($sf_object_id);
                    $this->sub->sf_lead = $sf_object_id;
                    $this->sub->save();
                    Log::info('Updated Sub Record. Subs ID: ' . $this->sub->id . ', SF Object ID: ' . $sf_object_id);

                    // * Insert Frontend Submission -------------------------------------------------------------------------------------------------------------------

                    $feSubmission = new FrontendSubmission($this->application, $this->leads);
                    $feSubmissionData = $feSubmission->mapData();

                    if ($feSubmissionData) {

                        $sf_fe_submission_id  = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, $application->id);
                        Log::info('Created FE Submission Record. Application ID: ' . $application->id . ', SF Object ID: ' . $sf_fe_submission_id);

                    }else{

                        Log::error('Error. Frontend Submission Data is empty. Application ID: ' . $application->id);
                    }

                    // // * Insert File Note -----------------------------------------------------------------------------------------------------------------------------

                    // $fileNoteData = [
                    //     "Lead__c"          => $sf_object_id,
                    //     "Body__c"          => "$fileNoteBody",
                    //     "IsPublic__c"      => true,
                    //     "PathNotes__c"     => true,
                    // ];

                    // $sf_file_note_id  = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $application->id);
                    // Log::info('Created File Note in Salesforce. Application ID: ' . $application->id . ', SF Object ID: ' . $sf_file_note_id);

                }

            } else {

                $opportunityID = $salesforce->fetchConvertedOpportunityId($lead);
                
                if(empty($opportunityID)){
                    
                    // * Update Lead -------------------------------------------------------------------------------------------------------------------
                    $leadData['Id'] = $lead;
                    $lead_id = $salesforce->updateSalesforceObj('Lead', $leadDataJSON += $leadData, $application->id);
                    Log::info('Updated Lead Record. Application ID: ' . $this->application->id . ', SF Object ID: ' . $lead_id);
                    
                } else {
                    
                    Log::error('Cannot update the lead. Lead already converted to an Opportunity. '.$opportunityID);
                    
                }
            }
        } catch (\Throwable $ex) {

            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
        }
    }

}
?>