<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Liability;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class LiabilitiesController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Liability))->response();
    }

    public function create(Request $request)
    {
        $liability = new Create(Liability::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Liability, $liability->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Liability, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Liability, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $liability = new Update(Liability::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Liability, $liability->make()->id))->response();
    }
}
