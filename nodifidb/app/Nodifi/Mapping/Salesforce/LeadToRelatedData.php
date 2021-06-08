<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\SalesforceDataController;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

class LeadToRelatedData extends ApplicationData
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
             
            [
                'application' => [

                    "attributes" => [
                        "type" => "Application__c"
                    ],
                    "Application_External_Id__c"    => "levin-" . self::$levin . "-Application__c-0",
                    "Primary_Applicant__c"          =>  $attributes['person-1-first-name'] . ' ' . $attributes['person-1-last-name'],
                    "RecordTypeId"                  =>  Helpers::getRecordTypeId('Application__c', $attributes['application-type']),
                ]
            ],
            [
                'accountList' => [ 
                    [

                    "attributes"=> [
                        "type"=> "Account"
                    ],
                    "Account_External_Id__c"=> "levin-".self::$levin."-Account-0",
                    "RecordTypeId"=> Helpers::getRecordTypeId('Account', 'nm: Individual'),
                    "Partition__c"=> self::$partition,
                    "FirstName"=> $attributes['person-1-first-name'],
                    "MiddleName"=> $attributes['person-1-middle-name'],
                    "LastName"=> $attributes['person-1-last-name'],
                    "PersonEmail"=> $attributes['person-1-email'],
                    ]
                ]
            ],
            [
                'roleList' => [
                    [

                    "attributes"=> [
                        "type"=> "Role__c"
                    ],
                    "Role_External_Id__c"=> "levin-" . self::$levin . "-Role__c-0",
                    "Application__c"=> "levin-" . self::$levin . "-Application__c-0",
                    "RecordTypeId"=>Helpers::getPeopleRoleRecordType('Applicant'),
                    "Account__c"=> "levin-". self::$levin . "-Account-0",
                    "Role_Type__c"=> "Primary Applicant",
                    "Mobile_Phone__c"=> $attributes['person-1-mobile'],
                    "Other_Phone__c"=> $attributes['person-1-other-phone'],
                    "Email__c"=> $attributes['person-1-email'],
                    "Partition__c"=> self::$partition,
                    "Primary_Contact_for_Application__c"=> true
                    ]
                ]
            ]

        ];

        
        return json_encode($finalJSONList);
    }

}
