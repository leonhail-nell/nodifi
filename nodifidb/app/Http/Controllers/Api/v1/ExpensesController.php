<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Expense;
use Illuminate\Http\Request;

class ExpensesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Expense::all())->response();
    }

    public function create(Request $request)
    {
        $expense = new Expense();
        $expense = $this->mapInputToModelFields($expense, $request->data['attributes']);
        $expense->save();

        return $this->jsonApi->init($expense)->response(true);
    }
}
