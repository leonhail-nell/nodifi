<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Controllers\SalesforceDataController;

class SalesforceFetchBrokerDataTestController extends Controller
{
    public function index(Request $request)
    {
        $brokerData = SalesforceDataController::fetchReferralCompanyContactById($request->route('broker_id'));
        dd($brokerData);
    }
}
