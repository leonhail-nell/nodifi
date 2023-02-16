<?php

namespace App\Http\Controllers\Api;

use App\Http\Responses\DashboardMetrics;
use Illuminate\Http\Request;

class DashboardController
{
    public function __invoke(Request $request)
    {
        return new DashboardMetrics($request);
    }
}
