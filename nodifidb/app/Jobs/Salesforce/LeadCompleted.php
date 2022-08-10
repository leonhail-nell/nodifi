<?php

namespace App\Jobs\Salesforce;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Lead;
use App\Nodifi\SalesforcePush;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class LeadCompleted extends SalesforcePush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    

    /**
     * Execute the job.
     *
     * @return void
     */

    public function handle()
    {
        if (blank($this->lead)) return $this->failed();
            
        $leadDataJSON = $this->leadData();
        $RelatedDataJSON = $this->leadRelatedData();
        $leadData = [
            'Lead_Data__c'         =>   $leadDataJSON,
            'Lead_Related_Data__c' =>   $RelatedDataJSON,
        ];

        try {

            $leadDataJSON = json_decode($leadDataJSON, true);

            $leadSalesforce = $this->salesforce->fetchLead($leadDataJSON);

            if (blank($leadSalesforce)) {

                $this->createLeadToSalesforce($leadDataJSON, $leadData, $this->application);
                $this->createFrontendSubmission();
               
            } else {

                data_set($leadData, 'Id', $leadSalesforce);

                Log::info('Lead Id found in Salesforce', [
                    'sf_lead_id' => data_get($leadData, 'Id'),
                ]);

                $this->updateLeadToSalesforce($leadDataJSON, $leadData, $this->application);
            }

        } catch (Throwable $e) {

            Log::error('Salesforce data push failed', [
                'error' => $e->getMessage(),
                'application' => $this->application->id,
            ]);
        }
    }

    public function leadData()
    {
        $finalJSONList = [

            'Finance_For_Business_Purposes__c'  =>      $this->lead->finance_for_business_purposes ?? null,
            'Loan_Type__c'                      =>      Helpers::getLeadLoanType($this->lead),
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
            'Positive_Path_Latest_Screen__c'    =>      'LPA - Roles',
            'Selected_Path__c'                  =>      'Lead Preliminary Assessment',
            'Stage__c'                          =>      'Open',
            'Status'                            =>      'New',
            'Channel__c'                        =>      $this->channel,
            'Partition__c'                      =>      $this->partition,
            'NODIFI_Submission_Type__c'         =>      ($this->partition == 'Nodifi' && ! ($this->lead->where('form', 'Price My Car')->exists()) ) ? Helpers::setSubmissionType($this->application) : null,
            'Lead_Loan_Amount__c'               =>      $this->lead->purchase_1_purchase_price ?? 0,
            'Purchase_Price__c'                 =>      $this->lead->purchase_1_purchase_price ?? null,
            'Is_FullApp__c'                     =>      false,
            'LeadSource'                        =>      $this->lead->where('form', 'Price My Car')->exists() ? 'Price My Car' : null,
            'Is_Hybrid_TnF__c'                  =>      $this->application->hybrid_tnf ? true : false,
            'Referral_Type__c'                  =>      Helpers::getReferralType($this->application),
        ];

        // * Set Introducer / Introducer Support -------------------------

        $introducer = Helpers::setIntroducerAndSupport($this->application, 'Lead', Lead::EVENTS['created']);

        if (! blank($introducer)) {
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
    
}
