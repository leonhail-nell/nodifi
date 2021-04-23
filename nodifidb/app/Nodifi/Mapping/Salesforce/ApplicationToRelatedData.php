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
use App\Traits\Leads\PurchaseList;
use App\Traits\Leads\ExpenseList;
use App\Traits\Leads\LiabilityList;
use App\Traits\Leads\IncomeList;
use App\Traits\Leads\AssetList;
use App\Traits\Leads\ReferenceList;
use App\Traits\Leads\FoLinkList;
use App\Traits\Leads\LeadData;

class ApplicationToRelatedData extends ApplicationData
{
    private $levin, $primary_applicant;
    
    private const LISTS_PATH = 'App\Nodifi\Mapping\Salesforce\Lists\\';

    // * Add your class mapping lists here
    private const LISTS = [
        'AccountRoleList',
        'RelationshipList',
        'RoleAddressList'
    ];

    // use AccountRoleList, PurchaseList, RelationshipList, ExpenseList, LiabilityList, IncomeList, AssetList, AddressList, RoleAddressList, ReferenceList, FoLinkList, LeadData;

    protected function mapData()
    {
        // ADDRESS LIST HERE
        // dd(Helpers::getAddressList($this->resources['addresses']));
        
        // $accounts       = new AccountRoleList();
        // $relationships  = new RelationshipList();
        // $role_address   = new RoleAddressList();
        // dd($role_address->getList());
        
        foreach(self::LISTS as $listsClass)
        {
            $className = $listsClass;
            $listsClass = self::LISTS_PATH . $listsClass;

            if ( !class_exists($listsClass) ) throw new Exception("$listsClass does not exist.");
            $lists = new $listsClass();
            $listData = $lists->getList();
            
            if(!empty($listData)){
                switch($className){
                    case "AccountRoleList":
                        list($relatedDataJSON['AccountList'],$relatedDataJSON['RoleList']) = $lists->getList();
                        
                        $relatedDataJSON['AccountList'] = DataHelpers::removeItemByKeyFromArray('id',$relatedDataJSON['AccountList']);
                        $relatedDataJSON['RoleList'] = DataHelpers::removeItemByKeyFromArray('id',$relatedDataJSON['RoleList']);
                        
                        break;
                        
                    default:
                        $relatedDataJSON[$className] = $lists->getList();
                        break;
                }
            }
            
        }
       
        dd($relatedDataJSON);
        
        
        
        
        
        
        
        // $data = $this->data();
        
        //initialize variables for all objects
        // $channel = Helpers::getChannel();
        // $partition = Helpers::getPartition($channel);
        // $loan_type = Helpers::getLoanType($data['loans']);
        // $primary_role = Helpers::getPrimaryRole($data['calculations'], $data['accounts']);
        // $primary_person = Helpers::getLeadPrimaryPerson($data['calculations'], $data['people']);
        // $levin = time();

        // //occupancy of primary person
        // list($current_address, $current_occupancy) = Helpers::getCurrentOccupancy($data['occupancies'], $data['addresses'], $primary_person['id']);
        
        // //accounts, roles, addresses
        // $addressList = $this->getAdressList($data['addresses']);
        
        
        // $accountRoleList = $this->getAccountRoleList($data['accounts'], $loan_type, $primary_role, $data['occupancies'], $data['parts'], $current_occupancy['residential-situation'], $partition, $levin);
        // $relationshipList = $this->getRelationshipList($data['accounts'], $data['people'], $data['calculations'], $data['parts'], $partition, $levin, $accountRoleList['roleList'], $data['calculations']);
        // $roleAddressList = $this->getRoleAddressList($data['occupancies'], $addressList, $accountRoleList['roleList'], $levin);
        // $application = $this->getApplication($data['calculations'], $accountRoleList);

        // //financial objects
        // $purchaseList = $this->getPurchaseList($data['purchases'],$levin);
        // $expenseList = $this->getExpenseList($data['expenses'], $accountRoleList['roleList'], $addressList, $levin);
        // $liabilityList = $this->getLiabilityList($data['liabilities'], $accountRoleList['roleList'], $partition, $levin);
        // $incomeList = $this->getIncomeList($data['incomes'], $data['calculations'], $data['loans'], $accountRoleList['roleList'], $addressList, $levin);
        // $assetList = $this->getAssetList($data['assets'], $accountRoleList['roleList'], $addressList, $levin);
        // $referenceList = $this->getReferenceList($data['references'],$addressList, $levin);
    
        // $foLinks = ['assets'      => $assetList,
        //             'expenses'    => $expenseList,
        //             'liabilities' => $liabilityList,
        //             'incomes'     => $incomeList];
        // $foLinkList = $this->getFoLinkList($foLinks, $levin);

        // $relatedDataJSON = [

        //     ['application'       =>     $application],
        //     ['roleList'          =>     DataHelpers::removeItemByKeyFromArray('id', $accountRoleList['roleList'])],
        //     ['accountList'       =>     DataHelpers::removeItemByKeyFromArray('id', $accountRoleList['accountList'])],
        //     ['opportunityList'   =>     $this->getOpporunityList()],
        //     ['relationshipList'  =>     $relationshipList],
        //     ['purchaseList'      =>     $purchaseList],
        //     ['incomeList'        =>     array_values(DataHelpers::removeItemByKeyFromArray('relationships', $incomeList))],
        //     ['expenseList'       =>     array_values(DataHelpers::removeItemByKeyFromArray('relationships', $expenseList))],
        //     ['liabilityList'     =>     array_values(DataHelpers::removeItemByKeyFromArray('relationships', $liabilityList))],
        //     ['assetList'         =>     array_values(DataHelpers::removeItemByKeyFromArray('relationships', $assetList))],
        //     ['foLinkList'        =>     $foLinkList],
        //     ['referenceList'     =>     $referenceList],
        //     ['roleAddressList'   =>     $roleAddressList]
            
        // ];

        return json_encode($relatedDataJSON);
        
    }

    
    private function getOpporunityList()
    {
        return [
            "opportunity" => [
                "attributes" => [
                    "type" => "Opportunity",
                ],
                "Has_Investment_Prop__c" => false,
                "Has_Owner_Occupied__c" => false
            ]
        ];
    }

    private function getApplication($calculations, $role_list)
    {
        $primary_account_id = Helpers::getPrimaryRole($calculations, $role_list['roleList']);
        $this->primary_applicant = Helpers::getPrimaryApplicantName($role_list['accountList'], $primary_account_id['Account__c']);

        return [
            "attributes" => [
                "type" => "Application__c"
            ],
            "Application_External_Id__c" => "levin-$this->levin-Application__c-0",
            "Primary_Applicant__c" => $this->primary_applicant

        ];

    }
}
