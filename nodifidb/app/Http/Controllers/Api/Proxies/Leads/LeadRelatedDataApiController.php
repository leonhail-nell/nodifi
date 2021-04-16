<?php

namespace App\Http\Controllers\Api\Proxies\Leads;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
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

class LeadRelatedDataApiController extends ApiController
{

<<<<<<< Updated upstream
    use AccountRoleList, PurchaseList, RelationshipList, ExpenseList, LiabilityList, IncomeList, AssetList, AddressList, RoleAddressList, ReferenceList;
=======
    use AccountRoleList, PurchaseList, RelationshipList, ExpenseList, LiabilityList, IncomeList, AssetList, AddressList, ReferenceList, FoLinkList;
>>>>>>> Stashed changes

    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'applications/177?calculate&include=parts,loan,businesses,people,references,purchases,assets,liabilities,expenses,incomes,occupancies,addresses,calculation,box';
       
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        //$this->datAPICall();

        /*** TEMPORARY LOAD THE JSON FILE FROM STORAGE */

        $fullPath = base_path() . "\\" . "storage\app\dat\\tests\application_117.json";

        // dd($fullPath);
        $json = json_decode(file_get_contents($fullPath), true);

        $json = $json;
        $partition = "Nodifi";
        $levin = time();

        foreach ($json['included'] as $key => $value) {
            
            switch($value['type']){
                
                case 'businesses':
                case 'people':
                    $accounts[] = $value;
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
        $foLinkList = $this->getFoLinkList($json['included'], $levin);
        dd($foLinkList);

        //accounts, roles, addresses
        $addressList = $this->getAdressList($addresses, $occupancies);
        $accountRoleList = $this->getAccountRoleList($accounts, $parts, $partition, $levin);
        $relationshipList = $this->getRelationshipList($accounts, $parts, $partition, $levin, $accountRoleList['roleList']);
        $roleAddressList = $this->getRoleAddressList($occupancies, $addressList, $accountRoleList['roleList'], $levin);

        //financial objects
        $purchaseList = $this->getPurchaseList($purchases,$levin);
        $expenseList = $this->getExpenseList($expenses, $accountRoleList['roleList'], $addressList, $levin);
        $liabilityList = $this->getLiabilityList($liabilities, $accountRoleList['roleList'], $partition, $levin);
        $incomeList = $this->getIncomeList($incomes, $calculations, $loans, $accountRoleList['roleList'], $addressList, $levin);
        $assetList = $this->getAssetList($assets, $accountRoleList['roleList'], $addressList, $levin);
        $referenceList = $this->getReferenceList($references,$addressList, $levin);
               
        // dd($referenceList);
        
    }
}
