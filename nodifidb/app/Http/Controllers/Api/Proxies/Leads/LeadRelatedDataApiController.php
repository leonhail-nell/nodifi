<?php

namespace App\Http\Controllers\Api\Proxies\Leads;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SalesforceDataController;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\DataHelpers;

use App\Traits\Leads\AccountRoleList;
use App\Traits\Leads\PurchaseList;
use App\Traits\Leads\RelationshipList;
use App\Traits\Leads\ExpenseList;
use App\Traits\Leads\LiabilityList;
use App\Traits\Leads\IncomeList;
use App\Traits\Leads\AssetList;
use App\Traits\Leads\AddressList;
use App\Traits\Leads\RoleAddressList;
use App\Traits\Leads\ReferenceList;
use App\Traits\Leads\FoLinkList;
use App\Traits\Leads\LeadData;

class LeadRelatedDataApiController extends ApiController
{
    private $levin, $primary_applicant;

    use AccountRoleList, PurchaseList, RelationshipList, ExpenseList, LiabilityList, IncomeList, AssetList, AddressList, RoleAddressList, ReferenceList, FoLinkList, LeadData;

    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'applications/177?calculate&include=parts,loan,businesses,people,references,purchases,assets,liabilities,expenses,incomes,occupancies,addresses,calculation,box';
       
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        //$this->datAPICall();

        /*** TEMPORARY LOAD THE JSON FILE FROM STORAGE */

        $fullPath = base_path() . "\\" . "storage\app\dat\\tests\chris_1.json";
        // $fullPath = base_path() . "\\" . "storage\app\dat\\tests\commercial-company-guarantor.json";

        $json = json_decode(file_get_contents($fullPath), true);

        $application_id = 177; //temporary
        $json = $json;
        $channel = "NODIFI";//Helpers::getChannel();
        $partition = "Nodifi";//Helpers::getPartition($channel);
        $levin = time();

        
        foreach ($json['included'] as $key => $value) {

            switch($value['type']){
                
                case 'businesses':
                case 'people':
                    $accounts[] = $value;
                    if ($value['type'] == 'people') {
                        $people[] = $value;
                    }
                    break;
                case 'calculations':
                case 'loans':
                    ${$value['type']} = $value;
                    break;
                    
                default:
                    ${$value['type']}[] = $value;
                    break;
                    
            }
            
        }

        //initialize variables for all objects
        $loan_type = Helpers::getLoanType($loans);
        $primary_role = Helpers::getPrimaryRole($calculations, $accounts);
        $primary_person = Helpers::getLeadPrimaryPerson($calculations, $people);

        //occupancy of primary person
        list($current_address, $current_occupancy) = Helpers::getCurrentOccupancy($occupancies, $addresses, $primary_person['id']);
        
        //accounts, roles, addresses
        $addressList = $this->getAdressList($addresses);
        $accountRoleList = $this->getAccountRoleList($accounts, $loan_type, $primary_role, $occupancies, $parts, $current_occupancy['residential-situation'], $primary_person['id'], $partition, $levin);
        $relationshipList = $this->getRelationshipList($accounts, $people, $calculations, $parts, $partition, $levin, $accountRoleList['roleList'], $calculations);
        $roleAddressList = $this->getRoleAddressList($accounts, $occupancies, $addressList, $accountRoleList['roleList'], $levin);
       
        

        $application = $this->getApplication($calculations, $accountRoleList);

        //financial objects
        $purchaseList = $this->getPurchaseList($purchases,$levin);
        $expenseList = $this->getExpenseList($expenses, $accountRoleList['roleList'], $addressList, $levin);
        $liabilityList = $this->getLiabilityList($liabilities, $accountRoleList['roleList'], $partition, $levin);
        $incomeList = $this->getIncomeList($incomes, $calculations, $loans, $accountRoleList['roleList'], $addressList, $levin);
        $assetList = $this->getAssetList($assets, $accountRoleList['roleList'], $addressList, $levin);
        $referenceList = $this->getReferenceList($references,$addressList, $levin);
    
        $foLinks = ['assets'      => $assetList,
                    'expenses'    => $expenseList,
                    'liabilities' => $liabilityList,
                    'incomes'     => $incomeList];
        $foLinkList = $this->getFoLinkList($foLinks, $levin);

        $relatedDataJSON = [

            ['application'       =>     $application],
            ['roleList'          =>     DataHelpers::removeItemByKeyFromArray('id', $accountRoleList['roleList'])],
            ['accountList'       =>     DataHelpers::removeItemByKeyFromArray('id', $accountRoleList['accountList'])],
            ['opportunityList'   =>     $this->getOpportunityList($loans)],
            ['relationshipList'  =>     $relationshipList],
            ['purchaseList'      =>     $purchaseList],
            ['incomeList'        =>     array_values(DataHelpers::removeItemByKeyFromArray('relationships', $incomeList))],
            ['expenseList'       =>     array_values(DataHelpers::removeItemByKeyFromArray('relationships', $expenseList))],
            ['liabilityList'     =>     array_values(DataHelpers::removeItemByKeyFromArray('relationships', $liabilityList))],
            ['assetList'         =>     array_values(DataHelpers::removeItemByKeyFromArray('relationships', $assetList))],
            ['foLinkList'        =>     $foLinkList],
            ['referenceList'     =>     $referenceList],
            ['roleAddressList'   =>     $roleAddressList]
            
        ];
        
        $leadDataJSON = $this->getLeadData($accounts, $primary_person, $incomes, $primary_role, $loans, $calculations, $boxes, $current_address, $purchaseList, $addresses, $occupancies, $partition, $channel);

        $leadData = [

            'Lead_Data__c'         =>   json_encode($leadDataJSON),
            'Lead_Related_Data__c' =>   json_encode($relatedDataJSON),

        ];

        $salesforce = new SalesforceDataController();
        $sf_object_id = $salesforce->insertLead($leadDataJSON += $leadData, $application_id);

        if (is_array($sf_object_id)) {
            
            $message = [
                "Success" => false,
                "Error Message" => $sf_object_id['message']
            ];

        } else {
            
            $message = [
                "Success" => true,
                "Salesforce Lead Id" => $sf_object_id
            ];
            
        }

        return response()->json($message);

    }

    
    private function getOpportunityList($loans)
    {
        return [
            "opportunity" => [
                "attributes" => [
                    "type" => "Opportunity",
                ],
                "Has_Investment_Prop__c" => false,
                "Has_Investment_Prop__c" => false,
                "Required_Loan_Amount__c" => $loans['attributes']['lead-loan-amount']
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
