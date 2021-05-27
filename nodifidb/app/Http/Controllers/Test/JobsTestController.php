<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Application\Application;
use App\Models\Flex\Flow; 

use App\Jobs\QueueJobTest;
use App\Jobs\MoveExpireBidFiles;
use App\Jobs\SalesforceFlowCompleted;

class JobsTestController extends Controller
{
    public function index(Request $request)
    {
        $resource = ucfirst($request->route('resource'));
        
        if($resource == "Move-expired-bid-files"){
            dispatch(new MoveExpireBidFiles());
        } else {
            dispatch(new QueueJobTest($resource));
        }
    }
    
    public function salesforceFlowCompleted(Request $request)
    {
        $application = Application::find($request->route('app_id'));
        $flow = Flow::where('slug', $request->route('flow'))->first();
        dispatch(new SalesforceFlowCompleted($application, $flow));
    }
}
