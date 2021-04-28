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

use Str;

class ApplicationToRelatedData extends ApplicationData
{
    private $levin, $primary_applicant;
    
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
        $finalJSONList = [
            ['application' => $this->getApplication()]
        ];
        $role_list = [];
        
        foreach(self::LISTS as $listsClass)
        {
            $className = $listsClass;
            $listsClass = self::LISTS_PATH . $listsClass;

            if ( !class_exists($listsClass) ) throw new Exception("$listsClass does not exist.");
            
            switch($className){
                case "AccountRoleList":
                    
                    $lists = new $listsClass();
                    $listData = $lists->getList($this->resources);
                    
                    if(!empty($listData)){
                        list($account_list,$role_list) = $listData;
                    
                        array_push($finalJSONList,['AccountList' => DataHelpers::removeItemByKeyFromArray('id',$account_list)]);
                        array_push($finalJSONList,['RoleList' => DataHelpers::removeItemByKeyFromArray('id',$role_list)]);
                    }
                    
                    break;
                    
                case "FoLinkList":
                        $lists = new $listsClass();
                        $listData = $lists->getList($foLinks);
                        
                        if(!empty($listData)){
                            array_push($finalJSONList,["$className" => $listData]);
                        }
                    break;
                
                case "OpportunityList":
                        $lists = new $listsClass();
                        $listData = $lists->getList($this->resources,$foLinks['assets']);
                        
                        if(!empty($listData)){
                            array_push($finalJSONList,["$className" => $listData]);
                        }
                    break;
                    
                case "ExpenseList":
                case "LiabilityList":
                case "AssetList":
                case "IncomeList":
                case "RelationshipList":
                case "RoleAddressList":
                    
                    $lists = new $listsClass();
                    $listData = $lists->getList($this->resources,$role_list);
                    
                    if(!empty($listData)){
                        if($className != "RelationshipList" && $className != "RoleAddressList"){
                            
                            $key = strtolower(Str::plural(str_replace('List','',$className)));
                            $foLinks[$key] = $listData;
                            
                            if($className=="IncomeList"){
                                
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
                    $lists = new $listsClass();
                    $listData = $lists->getList($this->resources);
                    
                    if(!empty($listData))
                        array_push($finalJSONList,["$className" => $listData]);
                    break;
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
