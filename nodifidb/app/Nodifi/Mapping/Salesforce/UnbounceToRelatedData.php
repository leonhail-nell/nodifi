<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\SalesforceDataController;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\DataHelpers;

use App\Nodifi\Mapping\Salesforce\Lists\AccountRoleList;
use App\Nodifi\Mapping\Salesforce\Lists\RoleAddressList;
use App\Nodifi\Mapping\Salesforce\Lists\PurchaseList;
use App\Nodifi\Mapping\Salesforce\Lists\OpportunityList;

use Str;

class UnbounceToRelatedData extends ApplicationData
{
    private $levin, $primary_applicant;
    
    private const LISTS_PATH = 'App\Nodifi\Mapping\Salesforce\Lists\\';

    // * Add your class mapping lists here
    private const LISTS = [
        'RoleAddressList',
        'PurchaseList',
        'OpportunityList',
    ];
    
    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    protected function mapData()
    {
        $foLinks = [];
        $finalJSONList = [
            ['application' => $this->getApplication()]
        ];
        
        foreach(self::LISTS as $listsClass)
        {
            $className = $listsClass;
            $listsClass = self::LISTS_PATH . $listsClass;

            if ( !class_exists($listsClass) ) throw new Exception("$listsClass does not exist.");
            $lists = new $listsClass();
            $listData = $lists->getList($this->resources);
                
            if(!empty($listData)){
                
                $key = strtolower(Str::plural(str_replace('List','',$className)));
                array_push($finalJSONList,["$className" => $listData]);
                
            }
            
        }
        
        return json_encode($finalJSONList);
        
    }

    private function getApplication()
    {
        $accountRoleList = new AccountRoleList();
        list($account_list,$role_list) = $accountRoleList->getList($this->resources);
        $calculations = $this->resources['calculations'];
        $levin = time();
        
        $primary_account_id = Helpers::getPrimaryRole($calculations, $role_list);
        $this->primary_applicant = Helpers::getPrimaryApplicantName($account_list, $primary_account_id['Account__c']);

        return [
            "attributes" => [
                "type" => "Application__c"
            ],
            "Application_External_Id__c"    => "levin-$levin-Application__c-0",
            "Primary_Applicant__c"          => $this->primary_applicant,
            "RecordTypeId"                  =>  Helpers::getRecordTypeId('Application__c', $calculations['attributes']['application-type'])

        ];

    }
}
