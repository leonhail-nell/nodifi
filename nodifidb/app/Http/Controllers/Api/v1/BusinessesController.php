<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Business;
use Illuminate\Http\Request;

class BusinessesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Business::all())->response();
    }

    public function create(Request $request)
    {
        $business = new Business();
        $business = $this->mapInputToModelFields($business, $request->data['attributes']);
        $business->save();

        return $this->jsonApi->init($business)->response(true);
    }
}
