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
use App\Traits\Leads\OpportunityList;

class LeadUnbounceDataApiController extends ApiController
{
    private $levin, $primary_applicant;

    use AccountRoleList, PurchaseList, RelationshipList, ExpenseList, LiabilityList, IncomeList, AssetList, AddressList, RoleAddressList, ReferenceList, FoLinkList, OpportunityList, LeadData;

    public function run(Request $request)
    {
        $fullPath = base_path() . "\\" . "storage\app\dat\\tests\dump1-flow-5-2.json";

        $json = json_decode(file_get_contents($fullPath), true);

        $application_id = 177; //temporary
        $json = $json;
        $channel = "NODIFI"; //Helpers::getChannel();
        $partition = "Nodifi"; //Helpers::getPartition($channel);
        $levin = time();


        foreach ($json['included'] as $key => $value) {

            switch ($value['type']) {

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
        list($current_address, $current_occupancy) = Helpers::getCurrentOccupancy($occupancies, "", $primary_person['id']);
        $accountRoleList = $this->getAccountRoleList($accounts, $loan_type, $primary_role, $occupancies, $parts, $current_occupancy['residential-situation'], $primary_person['id'], $partition, $levin);
        $purchaseList = $this->getPurchaseList($purchases, $levin);
        $incomeList = $this->getIncomeList($incomes, $calculations, $loans, $accountRoleList['roleList'], "", $levin);
        $roleAddressList = $this->getRoleAddressList($accounts, $occupancies, "", $accountRoleList['roleList'], $levin);

        $leadDataJSON = $this->getLeadData($accounts, $primary_person, $incomes, $primary_role, 
        $loans, $calculations, "", $current_address, $purchaseList, "", $occupancies, $partition, $channel);

        // $assetList = $this->getAssetList($assets, $accountRoleList['roleList'], $addressList, $levin);
        $application = $this->getApplication($calculations, $accountRoleList);
        $opportunityList = $this->getOpportunityList($loans, "");

        $relatedDataJSON = [

            ['application'       =>     $application],
            ['opportunityList'   =>     $opportunityList],
            ['purchaseList'      =>     $purchaseList],
            ['roleAddressList'   =>     $roleAddressList]

        ];

        $leadData = [

            'Lead_Data__c'         =>   json_encode($leadDataJSON),
            'Lead_Related_Data__c' =>   json_encode($relatedDataJSON),

        ];

        $body = $this->getFileNoteBody($incomeList, $purchaseList, $roleAddressList);
        
        $salesforce = new SalesforceDataController();
        $sf_lead_id = $salesforce->insertSalesforceObj('Lead', $leadDataJSON += $leadData, $application_id);

        $fileNoteData = [

            "Lead__c"          => $sf_lead_id,
            "Body__c"          => "$body",
            "IsPublic__c"      => true,

        ];
        
        $sf_file_note_id = $salesforce->insertSalesforceObj('File_Note__c', $fileNoteData, $application_id);


        if (is_array($sf_lead_id)) {

            $message = [
                "Success" => false,
                "Error Message" => $sf_lead_id['message'] += $sf_file_note_id['message']
            ];
        } else {

            $message = [
                "Success" => true,
                "Salesforce Lead Id" => $sf_lead_id,
                "Salesforce File Note Id" => $sf_file_note_id
            ];
        }

        return response()->json($message);

    }


    private function getApplication($calculations, $role_list)
    {
        $primary_account_id = Helpers::getPrimaryRole($calculations, $role_list['roleList']);
        $this->primary_applicant = Helpers::getPrimaryApplicantName($role_list['accountList'], $primary_account_id['Account__c']);

        return [
            "attributes" => [
                "type" => "Application__c"
            ],
            "Application_External_Id__c"    =>  "levin-$this->levin-Application__c-0",
            "Primary_Applicant__c"          =>  $this->primary_applicant,
            "RecordTypeId"                  =>  Helpers::getRecordTypeId('Application__c', $calculations['attributes']['application-type'])

        ];
    }

    private function getFileNoteBody($incomeList, $purchasList, $roleAddressList)
    {

        $income = DataHelpers::removeNullValues($incomeList);
        $purchase = DataHelpers::removeNullValues($purchasList);
        $role_address = DataHelpers::removeNullValues($roleAddressList);
        $body = array_merge($income, $purchase);
        $body = array_merge($body,$role_address);

        $exclude_keys = [
            'attributes', 'Application__c', 'Application1__c', 'RecordTypeId', 'Role__c', 'Income_External_Id__c',
            'h_Auto_Create_FO_Share__c'
        ];

        $array =  array_values(DataHelpers::removeItemByKeyFromArray($exclude_keys, $body));

        foreach ($array as $key => $value) {

            foreach ($value as $k => $val) {

                $str = ucwords(str_replace("__c", " ", $k));
                $str = str_replace("_", " ", $str);
                $string[] =  ucwords(str_replace("__c", " ", $str)) . " - " . $val;
            }
        }

        return implode("<br>", $string);


    }
       
}


?>