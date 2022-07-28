<?php

namespace App\Jobs\Salesforce;

use App\Http\Controllers\SalesforceDataController;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Lead;
use App\Nodifi\Mapping\Salesforce\FrontendSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LeadCompleted implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $lead;

    public static $levin;
    public static $partition;
    public static $channel;
    public static $application;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($lead)
    {
        $this->lead = $lead;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        self::pushToSalesforce($this->lead);
    }

    public static function pushToSalesforce($lead)
    {
        if (empty($lead)) {
            abort(400, 'Lead data is empty.');
        }

        self::$levin = time();
        self::$application = $lead->application;
        self::$partition = self::$application->getPartition();
        self::$channel = self::$application->getChannel();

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

            if (empty($leadSalesforce) && empty($sub->sf_lead)) {

                // * Insert Lead -------------------------------------------------------------------------------------------------------------------
                
                $sf_object_id = null;

                //* Customer shoud have at least LastName and Mobile or Email
                if($leadDataJSON['LastName'] != null && ($leadDataJSON['MobilePhone'] != null || $leadDataJSON['Email'] != null)){
                    $sf_object_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, self::$application->id);
                }
                
                // $sf_object_id = "00Q2O000001U2xuUAC";

                if (! is_array($sf_object_id) && $sf_object_id != null) {
                    Log::info('Created Lead Record. Lead Id: '.$lead->id.', SF Object ID: '.$sf_object_id);

                    $sub->application_number = $salesforce->fetchLeadEnquiryNumber($sf_object_id);
                    $sub->sf_lead = $sf_object_id;
                    $sub->save();

                    Log::info('Updated Sub Record. Subs ID: '.$sub->id.', SF Object ID: '.$sf_object_id);

                    // * Insert Frontend Submission -------------------------------------------------------------------------------------------------------------------

                    $feSubmission = new FrontendSubmission(self::$application, $lead);
                    $feSubmissionData = $feSubmission->mapData();

                    if ($feSubmissionData) {
                        $sf_fe_submission_id = $salesforce->insertSalesforceObj('Frontend_Submission__c', $feSubmissionData, self::$application->id);
                        Log::info('Created FE Submission Record. Lead Id: '.$lead->id.', SF Object ID: '.$sf_fe_submission_id);
                    } else {
                        Log::error('Error. Frontend Submission Data is empty. Lead Id: '.$lead->id);
                    }

                    return [

                        'status' => 200,
                        'data'   => [
                            'message'               => 'Lead Record Created in Salesforce.',
                            'lead-id'               => $lead->id,
                            'Salesforce Object Id'  => $sf_object_id,
                        ],
                    ];
                }
            } else {
                $opportunityID = $salesforce->fetchConvertedOpportunityId($leadSalesforce);

                if (empty($opportunityID)) {
                    unset($leadDataJSON['Stage__c']);
                    unset($leadDataJSON['Status']);

                    // * Update Lead -------------------------------------------------------------------------------------------------------------------

                    if (empty($leadSalesforce)) {
                        if (! empty($sub->sf_lead)) {
                            $leadData['Id'] = $sub->sf_lead;
                        } else {
                            Log::error('Cannot update the lead. No Lead ID found. Lead Id: '.$lead->id);
                        }
                    } else {
                        $sub->application_number = $salesforce->fetchLeadEnquiryNumber($leadSalesforce);
                        $sub->sf_lead = $leadSalesforce;
                        $sub->save();

                        Log::info('Updated Sub Record. Subs ID: '.$sub->id.', SF Object ID: '.$leadSalesforce);

                        $leadData['Id'] = $leadSalesforce;
                    }

                    $lead_id = $salesforce->updateSalesforceObj('Lead', $leadDataJSON += $leadData, self::$application->id);
                    Log::info('Updated Lead Record. Application ID: '.self::$application->id.', SF Object ID: '.$lead_id);
                } else {
                    Log::error('Cannot update the lead. Lead already converted to an Opportunity. '.$opportunityID);
                }
            }
        } catch (\Throwable $ex) {
            Log::error($ex);
            $path = explode('/', $ex->getFile());
            $message = 'Error: "'.$ex->getMessage().' ('.end($path).':'.$ex->getLine().')". Please contact support.';
            abort(400, $message);
        }
    }

    public static function leadData($lead)
    {
        $loanType = self::getLeadLoanType($lead);
        $posPath = ($loanType == 'Unsecured Personal Loan' || $loanType == 'Business Funding' || $loanType == 'Property') ? 'LPA - Loan' : 'LPA - Roles';
        $isPMC = $lead->where('form', 'Price My Car')->exists();
        $nod_submission_type = Helpers::setSubmissionType(self::$application);

        $finalJSONList = [

            'Finance_For_Business_Purposes__c'  =>      $lead->finance_for_business_purposes,
            'Loan_Type__c'                      =>      $loanType ?? null,
            'Bypass_Dupecheck__c'               =>      true,
            'Email'                             =>      $lead->person_1_email,
            'FirstName'                         =>      $lead->person_1_first_name,
            'LastName'                          =>      $lead->person_1_last_name ?? 'Unknown',
            'MiddleName'                        =>      $lead->person_1_middle_name,
            'MobilePhone'                       =>      $lead->person_1_mobile,
            'Inbound_Submission_Comments__c'    =>      $lead->notes,
            'RecordTypeId'                      =>      Helpers::getLeadRecordType($lead->loan_type),
            'Closed_Reason__c'                  =>      null,
            'From_Positive_Path__c'             =>      false,
            'Latest_Comment__c'                 =>      null,
            'Lead_Creation_Method__c'           =>      'Frontend Load',
            'Positive_Path_Latest_Screen__c'    =>      $posPath,
            'Selected_Path__c'                  =>      'Lead Preliminary Assessment',
            'Stage__c'                          =>      'Open',
            'Status'                            =>      'New',
            'Channel__c'                        =>      self::$channel,
            'Partition__c'                      =>      self::$partition,
            'NODIFI_Submission_Type__c'         =>      (self::$partition == 'Nodifi' && !$isPMC) ? $nod_submission_type : null,
            'Lead_Loan_Amount__c'               =>      $lead->purchase_1_purchase_price ?? null,
            'Purchase_Price__c'                 =>      $lead->purchase_1_purchase_price ?? null,
            'Is_FullApp__c'                     =>      false,
            'LeadSource'                        =>      $isPMC ? 'Price My Car' : null,
            'Is_Hybrid_TnF__c'                  =>      self::$application->hybrid_tnf ? true : false,

        ];

        // * Set Introducer / Introducer Support -------------------------

        $introducer = Helpers::setIntroducerAndSupport(self::$application, 'Lead', Lead::EVENTS['created']);

        if (! empty($introducer)) {
            $finalJSONList = array_merge($finalJSONList, $introducer);
        }

        return json_encode($finalJSONList);
    }

    public static function leadRelatedData($lead)
    {
        $finalJSONList = [

            [
                'application' => [

                    'attributes' => [
                        'type' => 'Application__c',
                    ],
                    'Application_External_Id__c'    => 'levin-'.self::$levin.'-Application__c-0',
                    'Primary_Applicant__c'          =>  $lead->person_1_first_name.' '.$lead->person_1_last_name,
                ],
            ],
            /*[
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
            ]*/

        ];

        return json_encode($finalJSONList);
    }

    public static function getLeadLoanType($lead)
    {
        if ($lead->loan_type == 'Unsecured') {
            if ($lead->finance_for_business_purposes == 'Yes') {
                $loan_type = 'Business Funding';
            } else {
                $loan_type = 'Unsecured Personal Loan';
            }
        } else {
            $loan_type = $lead->loan_type;
        }

        return $loan_type;
    }
}
