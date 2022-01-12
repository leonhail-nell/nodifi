<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use App\Jobs\QueueJobTest;
use App\Jobs\Salesforce\FlowCompleted;
use App\Models\Application\Application;
use App\Models\Flex\Flow;
use Illuminate\Http\Request;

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
        $flow = Flow::where('slug', $request->route('flow'))->first();
        dispatch(new FlowCompleted($application, $flow));
    }
}
