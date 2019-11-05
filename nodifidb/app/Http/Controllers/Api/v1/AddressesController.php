<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Address;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;

class AddressesController extends Controller
{

    public function list()
    {
        return $this->jsonApi->init(Address::all())->response();
    }

    public function create(Request $request)
    {
        $address = new Create(Address::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Address::with(Address::getRelated())->where('id', $address->make()->id)->first())->response(true);
    }
}
