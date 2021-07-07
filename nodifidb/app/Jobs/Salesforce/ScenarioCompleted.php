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
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;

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

        // * Commenting this as subs is created in POST application
        /*$application->sub()->updateOrCreate(
            [
                'application_id'   => $application->id
            ]
        );*/

        $this->sub = $application->sub;

        $mappinggService = new MappingService([$application,['1-5']]);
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

            // * Insert Lead -------------------------------------------------------------------------------------------------------------------

            $sf_object_id = $salesforce->insertSalesforceObj('Case', $caseDataJSON, $application->id);
            Log::info('Created Case Record for Scenario. Application ID: ' . $this->application->id . ', SF Object ID: ' . $sf_object_id);

            if ($sf_object_id) {

                $this->sub->application_number = $salesforce->fetchCaseApplicationNumber($sf_object_id);
                $this->sub->sf_scenario = $sf_object_id;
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

                // * Insert File Note -----------------------------------------------------------------------------------------------------------------------------

                // $fileNoteData = [
                //     "Case__c"          => $sf_object_id,
                //     "Body__c"          => "$fileNoteBody",
                //     "IsPublic__c"      => true,
                //     "PathNotes__c"     => true,
                // ];

                // $sf_file_note_id  = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $application->id);
                // Log::info('Created File Note in Salesforce. Application ID: ' . $application->id . ', SF Object ID: ' . $sf_file_note_id);

            }

        } catch (\Throwable $ex) {

            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
        }
    }

}
?>