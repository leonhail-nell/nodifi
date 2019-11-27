<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class ApplicationsController extends ApiController
{

    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Application))->response();
    }

    public function create(Request $request)
    {
        $application = new Create(Application::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Application, $application->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Application, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Application, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $application = new Update(Application::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Application, $application->make()->id))->response();
    }
}
