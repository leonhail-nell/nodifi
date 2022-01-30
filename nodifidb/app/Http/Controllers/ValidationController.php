<?php

namespace App\Http\Controllers;

use App\Nodifi\ValidationEngine\ValidationEngine;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    public function validateApplication(\App\Models\Application\Application $application, Request $request)
    {
        ValidationEngine::validateApplication($application);
    }
}
