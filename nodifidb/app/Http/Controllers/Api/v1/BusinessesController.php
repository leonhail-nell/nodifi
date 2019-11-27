<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Business;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class BusinessesController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Business))->response();
    }

    public function create(Request $request)
    {
        $business = new Create(Business::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Business, $business->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Business, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Business, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $business = new Update(Business::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Business, $business->make()->id))->response();
    }
}
