<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Purchase;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class PurchasesController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Purchase))->response();
    }

    public function create(Request $request)
    {
        $purchase = new Create(Purchase::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Purchase, $purchase->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Purchase, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Purchase, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $purchase = new Update(Purchase::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Purchase, $purchase->make()->id))->response();
    }
}
