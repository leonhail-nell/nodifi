<?php

namespace App\Jobs\Salesforce;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Lead;
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Throwable;

class ScenarioCompleted implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $lead;
    public $levin;
    public $partition;
    public $channel;
    public $application;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($lead)
    {
        $this->lead = $lead;
        $this->levin = time();
        $this->application = $lead->application;
        $this->partition = $this->application->getPartition();
        $this->channel = $this->application->getChannel();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (blank($this->lead)) return;

        $sub = $this->application->sub;

        $caseDataJSON = $this->leadData();

        try {

            $caseDataJSON = json_decode($caseDataJSON, true);

            $salesforce = App::make(SalesforceDataController::class);
            $caseSalesforce = $salesforce->fetchCase($caseDataJSON);

            if (blank($caseSalesforce)) {

                // * Insert Lead -------------------------------------------------------------------------------------------------------------------

                $sf_object_id = $salesforce->insertSalesforceObj('Case', $caseDataJSON, $this->application);

                if (! is_array($sf_object_id)) {
                    Log::info('Created Case Record.', [
                        'lead_id' => $this->lead->id,
                        'sf_case_id' => $sf_object_id,
                    ]);

                    $sub->application_number = $salesforce->fetchCaseApplicationNumber($sf_object_id);
                    $sub->sf_scenario = $sf_object_id;
                    $sub->save();

                    Log::info('Updated Sub Record.', [
                        'sub_id' => $sub->id,
                        'sf_case_id' => $sf_object_id,
                    ]);

                    // * Insert Frontend Submission -------------------------------------------------------------------------------------------------------------------

                    $feSubmissionData = App::make(FrontendSubmission::class,[
                        'application' => $this->application, 
                        'leads' => $this->lead
                    ])->mapData();

                    if ($feSubmissionData) {
                        $sf_fe_submission_id = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, $this->application);
                        Log::info('Created FE Submission Record.', [
                            'lead_id' => $this->lead->id,
                            'sf_frontend_submission_id' => $sf_fe_submission_id,
                        ]);
                    } else {
                        Log::error('Error. Frontend Submission Data is empty.', [
                            'sf_lead_id' => $this->lead->id,
                        ]);
                    }

                    return [

                        'status' => 200,
                        'data'   => [
                            'message'               => 'Case Record Created in Salesforce.',
                            'lead-id'               => $this->lead->id,
                            'Salesforce Object Id'  => $sf_object_id,
                        ],
                    ];
                }
            } else {

                // * Update Case -------------------------------------------------------------------------------------------------------------------

                if (empty($caseSalesforce)) {
                    if (! empty($sub->sf_scenario)) {
                        $caseDataJSON['Id'] = $sub->sf_scenario;
                    } else {
                        Log::error('Cannot update the case. No Case ID found.', [
                            'sf_lead_id' => $this->lead->id,
                        ]);
                    }
                } else {
                    $sub->application_number = $salesforce->fetchCaseApplicationNumber($caseSalesforce);
                    $sub->sf_scenario = $caseSalesforce;
                    $sub->save();

                    Log::info('Updated Sub Record.', [
                        'sub_id' => $sub->id,
                        'sf_case_id' => $caseSalesforce,
                    ]);

                    $caseDataJSON['Id'] = $caseSalesforce;
                }

                $case_id = $salesforce->updateSalesforceObj('Case', $caseDataJSON, $this->application);
                Log::info('Updated Lead Record.', [
                    'application_id' => $this->application->id,
                    'sf_case_id' => $case_id,
                ]);
            }
        } catch (Throwable $e) {
            Log::error('Salesforce data push failed.', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function leadData()
    {
        $finalJSONList = [

            'Finance_For_Business_Purposes__c' => $this->lead->finance_for_business_purposes ?? null,
            'Additional_Information__c'        => $this->lead->notes,
            'Subject'                          => 'Scenario - '.DataHelpers::sanitizeNames($this->lead->name),
            'Description'                      => $this->lead->description,
            'Strengths__c'                     => $this->lead->strengths,
            'Concerns__c'                      => $this->lead->concerns,
            'ABN__c'                           => $this->lead->business_1_abn_number ?? null,
            'GST_Registered__c'                => (strtolower($this->lead->business_1_gst_registered) == 'yes' ? true : false) ?? null,
            'Financials_Available__c'          => $this->lead->financials_available,
            'Partition__c'                     => $this->partition,
            'Channel__c'                       => $this->channel,
            'RecordTypeID'                     => '0128w0000004HV2AAM',

        ];

        // * Set Introducer / Introducer Support -------------------------

        $introducer = Helpers::setIntroducerAndSupport($this->application, 'Case', Lead::EVENTS['created']);

        if (! empty($introducer)) {
            $finalJSONList = array_merge($finalJSONList, $introducer);
        }

        return json_encode($finalJSONList);
    }
}
