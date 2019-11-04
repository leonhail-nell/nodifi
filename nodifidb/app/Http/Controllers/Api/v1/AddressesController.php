<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Address;
use Illuminate\Http\Request;

class AddressesController extends Controller
{

    public function list()
    {
        return $this->jsonApi->init(Address::all())->response();
    }

    public function create(Request $request)
    {
        $address = new Address();
        $address = $this->mapInputToModelFields($address, $request->data['attributes']);
        $address->save();

        return $this->jsonApi->init($address)->response(true);
    }
}
