<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Nodifi\ValidationEngine\ValidationEngine;

class ValidationController extends Controller
{
    public function validateApplication(\App\Models\Application\Application $application, Request $request)
    {
        ValidationEngine::validateApplication($application);
    }
}
