<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Linker;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class LinkersController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Linker::all())->response();
    }

    public function create(Request $request)
    {
        $linker = new Create(Linker::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Linker, $linker->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Linker, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Linker, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $linker = new Update(Linker::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Linker, $linker->make()->id))->response();
    }
}
