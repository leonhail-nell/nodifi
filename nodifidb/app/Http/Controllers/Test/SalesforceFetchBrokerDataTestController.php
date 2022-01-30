<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SalesforceDataController;
use Illuminate\Http\Request;

class SalesforceFetchBrokerDataTestController extends Controller
{
    public function index(Request $request)
    {
        $brokerData = SalesforceDataController::fetchReferralCompanyContactById($request->route('broker_id'));
        dd($brokerData);
    }
}
