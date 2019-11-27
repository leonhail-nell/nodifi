<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Loan;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class LoansController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Loan))->response();
    }

    public function create(Request $request)
    {
        $loan = new Create(Loan::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Loan, $loan->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Loan, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Loan, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $loan = new Update(Loan::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Loan, $loan->make()->id))->response();
    }
}
