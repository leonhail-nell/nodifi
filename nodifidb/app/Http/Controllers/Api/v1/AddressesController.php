<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Address;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class AddressesController extends ApiController
{

    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Address))->response();
    }

    public function create(Request $request)
    {
        $address = new Create(Address::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Address, $address->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Address, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Address, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $address = new Update(Address::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Address, $address->make()->id))->response();
    }
}
