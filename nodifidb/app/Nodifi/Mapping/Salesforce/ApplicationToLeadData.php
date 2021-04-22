<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\Api\Proxies\Leads\ApiController;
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

class ApplicationToLeadData extends ApiController
{
    private $levin, $primary_applicant;

    use AccountRoleList, PurchaseList, RelationshipList, ExpenseList, LiabilityList, IncomeList, AssetList, AddressList, RoleAddressList, ReferenceList, FoLinkList, LeadData;

    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'applications/177?calculate&include=parts,loan,businesses,people,references,purchases,assets,liabilities,expenses,incomes,occupancies,addresses,calculation,box';
       
        parent::__construct($request);
    }

    public function map()
    {
        //$this->datAPICall();

        /*** TEMPORARY LOAD THE JSON FILE FROM STORAGE */

        $fullPath = base_path() . "\\" . "storage\app\dat\\tests\consumer-individual.json";
        // $fullPath = base_path() . "\\" . "storage\app\dat\\tests\application_117.json";

        $json = json_decode(file_get_contents($fullPath), true);

        $application_id = 177; //temporary
        $json = $json;
        $channel = Helpers::getChannel();
        $partition = Helpers::getPartition($channel);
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
        
        $purchaseList = $this->getPurchaseList($purchases,$levin);
        
        $leadDataJSON = $this->getLeadData($accounts, $primary_person, $incomes, $primary_role, $loans, $calculations, $boxes, $current_address, $purchaseList, $addresses, $occupancies, $partition, $channel);
        
        return json_encode($leadDataJSON);

        // $leadData = [

        //     'Lead_Data__c'         =>   json_encode($leadDataJSON),
        //     'Lead_Related_Data__c' =>   json_encode($relatedDataJSON),

        // ];

        // $salesforce = new SalesforceDataController();
        // $sf_object_id = $salesforce->insertLead($leadDataJSON += $leadData, $application_id);

        // if (is_array($sf_object_id)) {
            
        //     $message = [
        //         "Success" => false,
        //         "Error Message" => $sf_object_id['message']
        //     ];

        // } else {
            
        //     $message = [
        //         "Success" => true,
        //         "Salesforce Lead Id" => $sf_object_id
        //     ];
            
        // }

        // return response()->json($message);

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
