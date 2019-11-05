<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;

class ApplicationsController extends Controller
{

    public function list()
    {
        return $this->jsonApi->init(Application::all())->response();
    }

    public function create(Request $request)
    {
        $application = new Create(Application::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Application::with(Application::getRelated())->where('id', $application->make()->id)->first())->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Application, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Application, $id))->response(true);
    }
}
