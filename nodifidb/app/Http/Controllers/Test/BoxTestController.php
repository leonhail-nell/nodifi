<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class BoxTestController extends Controller
{

    /**
     * Basic examples for showing relationships
     *
     * @return Response
     */
    public function index($folder, $token)
    {
		
		view()->share('folder', $folder);

		view()->share('token', $token);
		
		return view('test.box');	
	}

}
