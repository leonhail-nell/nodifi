<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\SalesforceDataController;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\DataHelpers;

use App\Nodifi\Mapping\Salesforce\Lists\RoleAddressList;
use App\Nodifi\Mapping\Salesforce\Lists\PurchaseList;
use App\Nodifi\Mapping\Salesforce\Lists\IncomeList;

use Str;

class ApplicationToUnbounceFileNote extends ApplicationData
{   
    private const LISTS_PATH = 'App\Nodifi\Mapping\Salesforce\Lists\\';

    // * Add your class mapping lists here
    private const LISTS = [
        'AccountRoleList',
        'IncomeList',
        'PurchaseList',
        'RoleAddressList',
    ];
    
    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    protected function mapData()
    {
       $body = [];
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
                    }
                    
                    break;
                case "purchaseList":
                    $listData = $lists->getList();
                    break;
                    
                default:
                    $listData = $lists->getList($role_list);
                    break;
                    
            }
                
            if(!empty($listData) && $className!="accountRoleList") {
                $listData = DataHelpers::removeNullValues($listData);
                foreach ($listData as $data) {
                    array_push($body, $data);
                }
                
            }
            
        }

        $exclude_keys = [
            'attributes', 'Application__c', 'Application1__c', 'RecordTypeId', 'Role__c', 'Income_External_Id__c',
            'h_Auto_Create_FO_Share__c'
        ];

        $array =  array_values(DataHelpers::removeItemByKeyFromArray($exclude_keys, $body));

        foreach ($array as $key => $value) {

            foreach ($value as $k => $val) {

                $str = ucwords(str_replace("__c", " ", $k));
                $str = str_replace("_", " ", $str);
                $string[] =  ucwords(str_replace("__c", " ", $str)) . "- " . $val;
            }
        }

        $lender_selected = self::$resources['loans']['attributes']['quoted-lender-selected'];
        if ($lender_selected) {
            array_push($string, "Lender Selected - $lender_selected");
        }
    
        return implode("<br>", $string);
        
    }

}
