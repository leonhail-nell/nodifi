<?php

namespace App\Jobs\Salesforce;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Exception;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Controllers\SalesforceDataController;
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;

use App\Nodifi\Services\SalesforceLeadToCaseService;

class ScenarioCompleted implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $sub, $leads;
    
    public static $lead, $levin, $partition, $channel, $application;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($leads)
    {
        $this->leads = $leads;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        self::pushToSalesforce($this->leads);
    }
    
    public static function pushToSalesforce($lead)
    {
        if (empty($lead)) {
            abort(400, "Lead data is empty.");
        }

        self::$levin = time();
        self::$application = $lead->application;
        self::$partition = self::$application->getPartition();
        self::$channel = self::$application->getChannel();

        $sub = self::$application->sub;

        $caseDataJSON = self::leadData($lead);

        try {

            $caseDataJSON = json_decode($caseDataJSON, true);

            $salesforce = new SalesforceDataController();
            $caseSalesforce = $salesforce->fetchCase($caseDataJSON);

            // dd($caseSalesforce);

            if (empty($caseSalesforce) && empty($sub->sf_lead)) {

                // * Insert Lead -------------------------------------------------------------------------------------------------------------------

                $sf_object_id = $salesforce->insertSalesforceObj('Case', $caseDataJSON, self::$application->id);

                // $sf_object_id = "00Q2O000001TvCkUAK";

                if (!is_array($sf_object_id)) {

                    Log::info('Created Case Record. Lead Id: ' . $lead->id . ', SF Object ID: ' . $sf_object_id);

                    $sub->application_number = $salesforce->fetchCaseApplicationNumber($sf_object_id);
                    $sub->sf_scenario = $sf_object_id;
                    $sub->save();
                    
                    Log::info('Updated Sub Record. Subs ID: ' . $sub->id . ', SF Object ID: ' . $sf_object_id);

                    // * Insert Frontend Submission -------------------------------------------------------------------------------------------------------------------

                    $feSubmission = new FrontendSubmission(self::$application, $lead);
                    $feSubmissionData = $feSubmission->mapData();

                    if ($feSubmissionData) {

                        $sf_fe_submission_id  = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, self::$application->id);
                        Log::info('Created FE Submission Record. Lead Id: ' . $lead->id .  ', SF Object ID: ' . $sf_fe_submission_id);
                    
                    } else {

                        Log::error('Error. Frontend Submission Data is empty. Lead Id: ' . $lead->id);
                    }

                    return [

                        'status' => 200,
                        'data'   => [
                            'message'               => 'Case Record Created in Salesforce.',
                            'lead-id'               => $lead->id,
                            'Salesforce Object Id'  => $sf_object_id,
                        ]
                    ];
                }

            
            } else {

                // * Update Case -------------------------------------------------------------------------------------------------------------------
                
                if(empty($caseSalesforce)){
                        
                    if(!empty($sub->sf_scenario)){

                        $caseDataJSON['Id'] = $sub->sf_scenario;

                    } else {
                        
                        Log::error('Cannot update the case. No Case ID found. Lead Id: ' . $lead->id);
                    }
                    
                } else {

                    $sub->application_number = $salesforce->fetchCaseApplicationNumber($caseSalesforce);
                    $sub->sf_scenario = $caseSalesforce;
                    $sub->save();
                    
                    Log::info('Updated Sub Record. Subs ID: ' . $sub->id . ', SF Object ID: ' . $caseSalesforce);
                    
                    $caseDataJSON['Id'] = $caseSalesforce;
                }
                
                $case_id = $salesforce->updateSalesforceObj('Case', $caseDataJSON, self::$application->id);
                Log::info('Updated Case Record. Application ID: ' . self::$application->id . ', SF Object ID: ' . $case_id);
               
            }


        } catch (\Throwable $ex) {

            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
            abort(400, $message);

        }

    }

    public static function leadData($lead)
    {

        $finalJSONList = [

            "Finance_For_Business_Purposes__c" => $lead->finance_for_business_purposes,
            "Additional_Information__c"        => $lead->notes,
            "Subject"                          => "Scenario - " . $lead->name,
            "Description"                      => $lead->description,
            "Strengths__c"                     => $lead->strengths,
            "Concerns__c"                      => $lead->concerns,
            "ABN__c"                           => $lead->business_1_abn_number ?? null,
            "GST_Registered__c"                => (strtolower($lead->business_1_gst_registered) == "yes" ? true : false)  ?? null,
            "Financials_Available__c"          => $lead->financials_available,
            "Partition__c"                     => self::$partition,
            "Channel__c"                       => self::$channel,
            "RecordTypeID"                     => config('app.env') == "production" ? "0128w0000004HV2AAM" : "0122O000000sSPO"

        ];

        // * Get Introducer -------------------------

        if (!empty(self::$application)) {

            if (!empty(self::$application->creator()->first())) {
                $intoducer_username = self::$application->creator()->first()->username;
                // $intoducer_email = "tran.zha@loanmarket.com.au"; //"john@motorhut.com.au"; // sample emails only

                if ($intoducer_username != null) {
                    $introducer = Helpers::getIntroducer($intoducer_username, false, 'Case');

                    if (is_array($introducer)) {
                        $finalJSONList += $introducer;
                    }
                }
            }
        }

        return json_encode($finalJSONList);

    }

}
?>