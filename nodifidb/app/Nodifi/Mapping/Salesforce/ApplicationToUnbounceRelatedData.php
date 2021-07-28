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

class ApplicationToUnbounceRelatedData extends ApplicationData
{
    
    private const LISTS_PATH = 'App\Nodifi\Mapping\Salesforce\Lists\\';

    // * Add your class mapping lists here
    private const LISTS = [
        'AccountRoleList',
        'AssetList',
        'RoleAddressList',
        'PurchaseList',
        'OpportunityList',
        'IncomeList'
    ];
    
    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    protected function mapData()
    {
        $account_list = [];
        $role_list = [];
        $asset_list = [];
        $purchase_list = [];
        $finalJSONList = [];
        $addresses = (self::$resources['addresses']) ?? null;
        self::$address_list = Helpers::getAddressList($addresses);
        
        foreach(self::LISTS as $listsClass)
        {
            $className = lcfirst($listsClass);
            $listsClass = self::LISTS_PATH . $listsClass;

            if ( !class_exists($listsClass) ) throw new Exception("$listsClass does not exist.");
            $lists = new $listsClass();
            
            switch($className){
                case "accountRoleList":
                    
                    $listData = $lists->getList();
                    
                    if(!empty($listData)){
                        list($account_list,$role_list) = $listData;
                        
                        array_push($finalJSONList,['accountList' => DataHelpers::removeItemByKeyFromArray('id',$account_list)]);
                        array_push($finalJSONList,['roleList' => DataHelpers::removeItemByKeyFromArray('id',$role_list)]);
                    }
                    
                    break;
                case "assetList":
                    $asset_list = $lists->getList($role_list);
                    if(!empty($asset_list))
                        array_push($finalJSONList,["assetList" => $asset_list]);
                    break;
                    
                case "roleAddressList":
                    $listData = $lists->getList($role_list);
                    break;
                    
                case "opportunityList":
                    $listData = $lists->getList($asset_list);
                    break;

                case "purchaseList":
                    $listData = $lists->getList($purchase_list);
                    break;

                case "incomeList":
                    $income_list = $lists->getList($role_list);
                    array_push($finalJSONList, ["$className" => array_values(DataHelpers::removeItemByKeyFromArray('relationships', $income_list))]);
                    break;
                    
                default:
                    $listData = $lists->getList();
                    break;
                    
            }

                
            if(!empty($listData) && $className != "accountRoleList" && $className != "assetList"){
                
                if($className == "opportunityList")
                    array_push($finalJSONList,$listData);
                else
                    array_push($finalJSONList,["$className" => $listData]);
                
            }
            
        }
        
        array_unshift($finalJSONList, 
            ['application' => $this->getApplication($account_list,$role_list)]
        );

        
        return json_encode($finalJSONList);
        
    }

    private function getApplication($account_list,$role_list)
    {
        
        $calculations = self::$resources['calculations'];
        $levin = time();
        
        $primary_account_id = Helpers::getPrimaryRole($calculations, $role_list);
        $primary_applicant = Helpers::getPrimaryApplicantName($account_list, $primary_account_id['Account__c']);
        $application_type = Helpers::getApplicationType($calculations);

        return [
            "attributes" => [
                "type" => "Application__c"
            ],
            "Application_External_Id__c"    => "levin-".self::$levin."-Application__c-0",
            "Primary_Applicant__c"          => $primary_applicant,
            "RecordTypeId"                  =>  Helpers::getRecordTypeId('Application__c', $application_type)

        ];

    }
}
