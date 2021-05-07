<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Application\Application;

use App\Jobs\QueueJobTest;
use App\Jobs\SalesforceFlowCompleted;

class JobsTestController extends Controller
{
    public function index(Request $request)
    {
        $resource = ucfirst($request->route('resource'));
        dispatch(new QueueJobTest($resource));
    }
    
    public function salesforceFlowCompleted(Request $request)
    {
        $application = Application::find($request->route('app_id'));
        dispatch(new SalesforceFlowCompleted($application,$request->route('flow')));
    }
}
