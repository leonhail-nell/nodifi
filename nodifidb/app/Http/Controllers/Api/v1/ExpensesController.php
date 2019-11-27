<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Expense;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class ExpensesController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Expense))->response();
    }

    public function create(Request $request)
    {
        $expense = new Create(Expense::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Expense, $expense->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Expense, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Expense, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $expense = new Update(Expense::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Expense, $expense->make()->id))->response();
    }
}
