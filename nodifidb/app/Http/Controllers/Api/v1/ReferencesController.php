<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Controller;
use App\Models\Application\Reference;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class ReferencesController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Reference))->response();
    }

    public function create(Request $request)
    {
        $reference = new Create(Reference::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Reference, $reference->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Reference, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Reference, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $reference = new Update(Reference::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Reference, $reference->make()->id))->response();
    }
}
