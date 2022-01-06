<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;

class BoxTestController extends Controller
{
    /**
     * Basic examples for showing relationships.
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
