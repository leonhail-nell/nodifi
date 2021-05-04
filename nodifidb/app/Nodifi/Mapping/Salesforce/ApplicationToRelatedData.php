<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\SalesforceDataController;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\DataHelpers;

use App\Nodifi\Mapping\Salesforce\Lists\AccountRoleList;
use App\Nodifi\Mapping\Salesforce\Lists\RelationshipList;
use App\Nodifi\Mapping\Salesforce\Lists\RoleAddressList;
use App\Nodifi\Mapping\Salesforce\Lists\PurchaseList;
use App\Nodifi\Mapping\Salesforce\Lists\ExpenseList;
use App\Nodifi\Mapping\Salesforce\Lists\LiabilityList;
use App\Nodifi\Mapping\Salesforce\Lists\IncomeList;
use App\Nodifi\Mapping\Salesforce\Lists\AssetList;
use App\Nodifi\Mapping\Salesforce\Lists\ReferenceList;
use App\Nodifi\Mapping\Salesforce\Lists\FoLinkList;
use App\Nodifi\Mapping\Salesforce\Lists\OpportunityList;
use App\Nodifi\Mapping\Salesforce\Lists\LeadDataList;

use Str;

class ApplicationToRelatedData extends ApplicationData
{
    
    private const LISTS_PATH = 'App\Nodifi\Mapping\Salesforce\Lists\\';

    // * Add your class mapping lists here
    private const LISTS = [
        'AccountRoleList',
        'RelationshipList',
        'RoleAddressList',
        'PurchaseList',
        'ExpenseList',
        'LiabilityList',
        'IncomeList',
        'AssetList',
        'ReferenceList',
        'FoLinkList',
        'OpportunityList',
    ];
    
    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    protected function mapData()
    {
        $foLinks = [];
        $finalJSONList = [];
        $account_list = [];
        $role_list = [];
        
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
                    
                case "foLinkList":
                        $listData = $lists->getList($foLinks);
                        
                        if(!empty($listData)){
                            array_push($finalJSONList,["$className" => $listData]);
                        }
                    break;
                
                case "opportunityList":
                        $assets = ($foLinks['assets']) ?? null;
                        $listData = $lists->getList($assets);
                        
                        if(!empty($listData)){
                            array_push($finalJSONList,[$listData]);
                        }
                    break;
                    
                case "expenseList":
                case "liabilityList":
                case "assetList":
                case "incomeList":
                case "relationshipList":
                case "roleAddressList":
                    
                    $listData = $lists->getList($role_list);
                    
                    if(!empty($listData)){
                        if($className != "relationshipList" && $className != "roleAddressList"){
                            
                            $key = strtolower(Str::plural(str_replace('List','',$className)));
                            $foLinks[$key] = $listData;
                            
                            if($className=="incomeList"){
                                
                                array_push($finalJSONList,["$className" => array_values(DataHelpers::removeItemByKeyFromArray(['relationships', 'Estimated_Term_in_Months', 'Estimated_Gap_Before_Weeks'],$listData))]);
                                
                            } else {
                                array_push($finalJSONList,["$className" => array_values(DataHelpers::removeItemByKeyFromArray('relationships',$listData))]);
                            }
                            
                        
                        } else {
                        
                            array_push($finalJSONList,["$className" => $listData]);
                        
                        }
                        
                    } 
                    
                    break;
              
                default:
                    $listData = $lists->getList();
                    
                    if(!empty($listData))
                        array_push($finalJSONList,["$className" => $listData]);
                    break;
            }
            
        }
        
        array_unshift($finalJSONList, 
            ['application' => $this->getApplication($account_list,$role_list)]
        );

        /*
        * Uncomment this to push lead in SF 
        * Testing purposes only. Use this to check if related data json has no errors
        */

        /*$leadData = new LeadDataList();
        $leadDataJSON = $leadData->getList();
        $leadData = [

            'Lead_Data__c'         =>   json_encode($leadDataJSON),
            'Lead_Related_Data__c' =>   json_encode($finalJSONList),

        ];
        $salesforce = new SalesforceDataController();
        $sf_object_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, null);
        dd($sf_object_id);*/
        
        return json_encode($finalJSONList);
        
    }

    private function getApplication($account_list,$role_list)
    {
        $calculations = self::$resources['calculations'];
        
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
