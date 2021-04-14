<?php

namespace App\Http\Controllers\Api\Proxies;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class RelatedDataJSONController extends DATApiController
{
    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'applications/177?calculate&include=parts,loan,businesses,people,references,purchases,assets,liabilities,expenses,incomes,occupancies,addresses,calculation,box';
       
        parent::__construct($request);
    }

    public function run(Request $request)
    {
        return $this->datAPICall();
    }
}
