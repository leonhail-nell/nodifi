<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Jobs\QueueJobTest;

class JobsTestController extends Controller
{
    public function index(Request $request)
    {
        $resource = ucfirst($request->route('resource'));
        dispatch(new QueueJobTest($resource));
    }
}
