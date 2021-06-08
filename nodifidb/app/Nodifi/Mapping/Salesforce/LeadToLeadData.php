<?php
namespace App\Nodifi\Mapping\Salesforce;
use App\Nodifi\Mapping\Salesforce\ApplicationData;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Application;

class LeadToLeadData extends ApplicationData
{

    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    protected function mapData()
    {
        $leads = self::$resources['leads'];
        $attributes = null;
        foreach ($leads as $key => $value) {
           if ($value['attributes']['form'] == 'Tick n Flick') {
                $attributes = $value['attributes'];
                break;
           }
        }

        if (!is_array($attributes)) {
            abort(400, "Tick n Flick data is empty.");
        }

        $finalJSONList = [

            'Finance_For_Business_Purposes__c'  =>      $attributes['finance-for-business-purposes'],
            "Loan_Type__c"                      =>      $attributes['loan-type'],
            "Lead_Application_Type__c"          =>      $attributes['application-type'],
            "Bypass_Dupecheck__c"               =>      true,
            'Email'                             =>      $attributes['person-1-email'],
            'FirstName'                         =>      $attributes['person-1-first-name'],
            'LastName'                          =>      $attributes['person-1-last-name'],
            'MiddleName'                        =>      $attributes['person-1-middle-name'],
            'MobilePhone'                       =>      $attributes['person-1-mobile'],
            'Inbound_Submission_Comments__c'    =>      $attributes['notes'],
            "RecordTypeId"                      =>      Helpers::getLeadRecordType($attributes['loan-type']),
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
            
        ];

        //get introducer
        $application = Application::find(self::$application['id']);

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

}


?>