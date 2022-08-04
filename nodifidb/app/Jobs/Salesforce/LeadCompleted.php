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
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Throwable;

class LeadCompleted implements ShouldQueue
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

        $leadDataJSON = $this->leadData();
        $RelatedDataJSON = $this->leadRelatedData();
        $leadData = [
            'Lead_Data__c'         =>   $leadDataJSON,
            'Lead_Related_Data__c' =>   $RelatedDataJSON,
        ];

        try {

            $leadDataJSON = json_decode($leadDataJSON, true);

            $salesforce = App::make(SalesforceDataController::class);
            $leadSalesforce = $salesforce->fetchLead($leadDataJSON);

            if (blank($leadSalesforce)) {

                // * Insert Lead -------------------------------------------------------------------------------------------------------------------
                
                $sf_object_id = null;

                //* Customer shoud have at least LastName and Mobile or Email
                if($leadDataJSON['LastName'] != null && ($leadDataJSON['MobilePhone'] != null || $leadDataJSON['Email'] != null)){
                    $sf_object_id = $salesforce->insertSalesforceObj('Lead', array_merge($leadDataJSON, $leadData), $this->application);
                }
                
                // $sf_object_id = "00Q2O000001U2xuUAC";

                if (! is_array($sf_object_id) && $sf_object_id != null) {
                    Log::info('Created Lead Record.', [
                        'lead_id' => $this->lead->id,
                        'sf_lead_id' => $sf_object_id,
                    ]);

                    $sub->application_number = $salesforce->fetchLeadEnquiryNumber($sf_object_id);
                    $sub->sf_lead = $sf_object_id;
                    $sub->save();

                    Log::info('Updated Sub Record.', [
                        'sub_id' => $sub->id,
                        'sf_lead_id' => $sf_object_id,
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
                            'message'               => 'Lead Record Created in Salesforce.',
                            'lead-id'               => $this->lead->id,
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
                            Log::error('Cannot update the lead. No Lead ID found.', [
                                'sf_lead_id' => $this->lead->id,
                            ]);
                        }
                    } else {
                        $sub->application_number = $salesforce->fetchLeadEnquiryNumber($leadSalesforce);
                        $sub->sf_lead = $leadSalesforce;
                        $sub->save();

                        Log::info('Updated Sub Record.', [
                            'sub_id' => $sub->id,
                            'sf_lead_id' => $leadSalesforce,
                        ]);

                        $leadData['Id'] = $leadSalesforce;
                    }

                    $lead_id = $salesforce->updateSalesforceObj('Lead', array_merge($leadDataJSON,$leadData), $this->application);
                    Log::info('Updated Lead Record.', [
                        'application_id' => $this->application->id,
                        'lead_id' => $lead_id,
                    ]);
                } else {
                    Log::error('Cannot update the lead. Lead already converted to an Opportunity.', [
                        'opportunity_id' => $opportunityID,
                    ]);
                }
            }
        } catch (Throwable $e) {
            Log::error('Salesforce data push failed.', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function leadData()
    {
        $loanType = $this->getLeadLoanType();
        $posPath = ($loanType == 'Unsecured Personal Loan' || $loanType == 'Business Funding' || $loanType == 'Property') ? 'LPA - Loan' : 'LPA - Roles';
        $isPMC = $this->lead->where('form', 'Price My Car')->exists();
        $nod_submission_type = Helpers::setSubmissionType($this->application);

        $finalJSONList = [

            'Finance_For_Business_Purposes__c'  =>      $this->lead->finance_for_business_purposes ?? null,
            'Loan_Type__c'                      =>      $loanType ?? null,
            'Bypass_Dupecheck__c'               =>      true,
            'Email'                             =>      $this->lead->person_1_email,
            'FirstName'                         =>      $this->lead->person_1_first_name,
            'LastName'                          =>      $this->lead->person_1_last_name ?? 'Unknown',
            'MiddleName'                        =>      $this->lead->person_1_middle_name,
            'MobilePhone'                       =>      $this->lead->person_1_mobile,
            'Inbound_Submission_Comments__c'    =>      $this->lead->notes,
            'RecordTypeId'                      =>      Helpers::getLeadRecordType($this->lead->loan_type),
            'Closed_Reason__c'                  =>      null,
            'From_Positive_Path__c'             =>      false,
            'Latest_Comment__c'                 =>      null,
            'Lead_Creation_Method__c'           =>      'Frontend Load',
            'Positive_Path_Latest_Screen__c'    =>      $posPath,
            'Selected_Path__c'                  =>      'Lead Preliminary Assessment',
            'Stage__c'                          =>      'Open',
            'Status'                            =>      'New',
            'Channel__c'                        =>      $this->channel,
            'Partition__c'                      =>      $this->partition,
            'NODIFI_Submission_Type__c'         =>      ($this->partition == 'Nodifi' && !$isPMC) ? $nod_submission_type : null,
            'Lead_Loan_Amount__c'               =>      $this->lead->purchase_1_purchase_price ?? null,
            'Purchase_Price__c'                 =>      $this->lead->purchase_1_purchase_price ?? null,
            'Is_FullApp__c'                     =>      false,
            'LeadSource'                        =>      $isPMC ? 'Price My Car' : null,
            'Is_Hybrid_TnF__c'                  =>      $this->application->hybrid_tnf ? true : false,

        ];

        // * Set Introducer / Introducer Support -------------------------

        $introducer = Helpers::setIntroducerAndSupport($this->application, 'Lead', Lead::EVENTS['created']);

        if (! empty($introducer)) {
            $finalJSONList = array_merge($finalJSONList, $introducer);
        }

        return json_encode($finalJSONList);
    }

    public function leadRelatedData()
    {
        $finalJSONList = [

            [
                'application' => [

                    'attributes' => [
                        'type' => 'Application__c',
                    ],
                    'Application_External_Id__c'    => 'levin-'.$this->levin.'-Application__c-0',
                    'Primary_Applicant__c'          =>  $this->lead->person_1_first_name.' '.$this->lead->person_1_last_name,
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

    public function getLeadLoanType()
    {
        if ($this->lead->loan_type == 'Unsecured') {
            if ($this->lead->finance_for_business_purposes == 'Yes') {
                $loan_type = 'Business Funding';
            } else {
                $loan_type = 'Unsecured Personal Loan';
            }
        } else {
            $loan_type = $this->lead->loan_type;
        }

        return $loan_type;
    }
}
