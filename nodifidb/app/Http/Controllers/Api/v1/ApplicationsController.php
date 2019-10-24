<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Request;

class ApplicationsController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Application::all())->response();
    }

    public function create(Request $request)
    {
        $application = new Application();
        $application->user_id = $request->user()->id;
        $application->save();

        return $this->jsonApi->init($application)->response(true);
    }
}
