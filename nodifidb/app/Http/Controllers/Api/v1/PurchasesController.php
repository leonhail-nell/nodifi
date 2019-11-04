<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Purchase;
use Illuminate\Http\Request;

class PurchasesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Purchase::all())->response();
    }

    public function create(Request $request)
    {
        $purchase = new Purchase();
        $purchase = $this->mapInputToModelFields($purchase, $request->data['attributes']);
        $purchase->save();

        return $this->jsonApi->init($purchase)->response(true);
    }
}
