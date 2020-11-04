<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Jobs\QueueJob;

class JobsTestController extends Controller
{
    public function index()
    {
        dispatch(new QueueJob())->onConnection('central');
    }
}
