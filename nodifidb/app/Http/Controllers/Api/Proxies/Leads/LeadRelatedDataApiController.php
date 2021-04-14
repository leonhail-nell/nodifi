<?php

namespace App\Http\Controllers\Api\Proxies\Leads;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Traits\Leads\AccountRoleList;
use App\Traits\Leads\PurchaseList;

class LeadRelatedDataApiController extends ApiController
{

    use AccountRoleList,PurchaseList;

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
        $kindsPath = base_path() . "\\" . "storage\app\dat\\tests\kinds-nested-json-array.json";

        // dd($fullPath);
        $json = json_decode(file_get_contents($fullPath), true);
        $jsonKinds = json_decode(file_get_contents($kindsPath), true);

        $json = $json;
        $partition = "Nodifi";
        $levin = time();

        foreach ($json['included'] as $key => $value) {

            switch ($value['type']) {
                case 'businesses':
                case 'people':
                    $accounts[] = $value;
                    break;
                case 'parts':
                    $parts[] = $value;
                    break;
                case 'purchases':
                    $purchases[] = $value;
                default:
                    # code...
                    break;
            }
        }

        $accountRoleList = $this->getAccountRoleList($accounts, $parts, $partition, $levin);
        $purchaseList = $this->getPurchaseList($purchases, $jsonKinds);

        // dd($accountRoleList);
        dd($purchaseList);
    }
}
