<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Controllers\FileExpireController;

class MoveFileTestController extends Controller
{
    public function index(Request $request)
    {
        FileExpireController::moveExpireFiles();
    }
}
