<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Income;
use Illuminate\Http\Request;

class IncomesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Income::all())->response();
    }

    public function create(Request $request)
    {
        $incomes = new Income();
        $incomes = $this->mapInputToModelFields($incomes, $request->data['attributes']);
        $incomes->save();

        return $this->jsonApi->init($incomes)->response(true);
    }
}
