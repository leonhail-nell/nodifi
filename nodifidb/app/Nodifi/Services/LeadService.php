<?php
namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Controllers\SalesforceDataController;
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;
use Illuminate\Support\Facades\Log;

class LeadService extends Service
{
    public static $lead, $levin, $partition, $channel, $application;

    protected $name = 'lead';
    protected $allowedActions = ['update'];

    protected function runService()
    {
        $data = $this->data();

        if ($this->isQueryService()) {
            self::$lead = $data;
        }

        $response = self::pushToSalesforce(self::$lead);

        $this->responseData   = $response['data'];
        $this->responseStatus = $response['status'];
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

        // * Create or Update Subs-----------------------------------
        self::$application->sub()->updateOrCreate(
            [
                'application_id'   => self::$application->id
            ]
        );

        $sub = self::$application->sub;
       
        $leadDataJSON = self::leadData($lead);
        $RelatedDataJSON = self::leadRelatedData($lead);

        try {

            $leadData = [

                'Lead_Data__c'         =>   $leadDataJSON,
                'Lead_Related_Data__c' =>   $RelatedDataJSON,

            ];

            $leadDataJSON = json_decode($leadDataJSON, true);

            $salesforce = new SalesforceDataController();
            $leadSalesforce = $salesforce->fetchLead($leadDataJSON);

            if (empty($leadSalesforce)) {

                // * Insert Lead -------------------------------------------------------------------------------------------------------------------

                $sf_object_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, self::$application->id);
                Log::info('Created Lead Record. Lead Id: ' . $lead->id . ', SF Object ID: ' . $sf_object_id);

                // $sf_object_id = "00Q2O000001TChQUAW";

                if ($sf_object_id) {

                    $sub->application_number = $salesforce->fetchLeadEnquiryNumber($sf_object_id);
                    $sub->sf_lead_id = $sf_object_id;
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
                            'message'               => 'Lead Record Created in Salesforce.',
                            'lead-id'               => $lead->id,
                            'Salesforce Object Id'  => $sf_object_id,
                        ]
                    ];
                }

            
            } else {

                Log::error('Lead already exist in Salesforce. ' . $leadSalesforce);

                return [
                    'status' => 400,
                    'data'   => [
                        'message' => 'Lead already exist in Salesforce ' . $leadSalesforce,
                        'lead-id'  => $lead->id
                    ]
                ];

                
            }


        } catch (\Throwable $ex) {

            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';

            return [
                'status' => 400,
                'data'   => [
                    'message' => $message,
                    'lead-id'  => $lead->id
                ]
            ];

        }

    }

    public static function leadData($lead)
    {

        $finalJSONList = [

            'Finance_For_Business_Purposes__c'  =>      $lead->finance_for_business_purposes,
            "Loan_Type__c"                      =>      $lead->loan_type,
            "Bypass_Dupecheck__c"               =>      true,
            'Email'                             =>      $lead->person_1_email,
            'FirstName'                         =>      $lead->person_1_first_name,
            'LastName'                          =>      $lead->person_1_last_name,
            'MiddleName'                        =>      $lead->person_1_middle_name,
            'MobilePhone'                       =>      $lead->person_1_mobile,
            'Inbound_Submission_Comments__c'    =>      $lead->notes,
            "RecordTypeId"                      =>      Helpers::getLeadRecordType($lead->loan_type),
            "Closed_Reason__c"                  =>      null,
            "From_Positive_Path__c"             =>      false,
            "Latest_Comment__c"                 =>      null,
            "Lead_Creation_Method__c"           =>      "Frontend Load",
            "Positive_Path_Latest_Screen__c"    =>      "LPA - Roles",
            "Selected_Path__c"                  =>      "Lead Preliminary Assessment",
            "Stage__c"                          =>      "Open",
            "Status"                            =>      "New",
            "Channel__c"                        =>      self::$channel,
            "Partition__c"                      =>      self::$partition,
            "NODIFI_Submission_Type__c"         =>      "Lead",

        ];

        // * Get Introducer -------------------------

        if (!empty($application)) {

            if (!empty($application->creator()->first())) {
                $intoducer_email = $application->creator()->first()->email;
                // $intoducer_email = "tran.zha@loanmarket.com.au"; //"john@motorhut.com.au"; // sample emails only

                if ($intoducer_email != null) {
                    $introducer = Helpers::getIntroducer($intoducer_email);

                    if (is_array($introducer)) {
                        $finalJSONList += $introducer;
                    }
                }
            }
        }

        return json_encode($finalJSONList);

    }

    public static function leadRelatedData($lead)
    {

        $finalJSONList = [

            [
                'application' => [

                    "attributes" => [
                        "type" => "Application__c"
                    ],
                    "Application_External_Id__c"    => "levin-" . self::$levin . "-Application__c-0",
                    "Primary_Applicant__c"          =>  $lead->person_1_first_name . ' ' . $lead->person_1_last_name,
                ]
            ],
            [
                'accountList' => [
                    [

                        "attributes" => [
                            "type" => "Account"
                        ],
                        "Account_External_Id__c" => "levin-" . self::$levin . "-Account-0",
                        "RecordTypeId" => Helpers::getRecordTypeId('Account', 'nm: Individual'),
                        "Partition__c" => self::$partition,
                        "FirstName" => $lead->person_1_first_name,
                        "MiddleName" => $lead->person_1_middle_name,
                        "LastName" => $lead->person_1_last_name,
                        "PersonEmail" => $lead->person_1_email,
                    ]
                ]
            ],
            [
                'roleList' => [
                    [

                        "attributes" => [
                            "type" => "Role__c"
                        ],
                        "Role_External_Id__c" => "levin-" . self::$levin . "-Role__c-0",
                        "Application__c" => "levin-" . self::$levin . "-Application__c-0",
                        "RecordTypeId" => Helpers::getPeopleRoleRecordType('Applicant'),
                        "Account__c" => "levin-" . self::$levin . "-Account-0",
                        "Role_Type__c" => "Primary Applicant",
                        "Mobile_Phone__c" => $lead->person_1_mobile,
                        "Other_Phone__c" => $lead->person_1_other_phone,
                        "Email__c" => $lead->person_1_email,
                        "Partition__c" => self::$partition,
                        "Primary_Contact_for_Application__c" => true
                    ]
                ]
            ]

        ];

        return json_encode($finalJSONList);
    }

}

?>