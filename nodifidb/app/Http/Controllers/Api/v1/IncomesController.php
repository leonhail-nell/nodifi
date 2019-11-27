<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Income;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class IncomesController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Income))->response();
    }

    public function create(Request $request)
    {
        $income = new Create(Income::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Income, $income->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Income, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Income, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $income = new Update(Income::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Income, $income->make()->id))->response();
    }
}
