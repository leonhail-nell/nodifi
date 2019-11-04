<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Loan;
use Illuminate\Http\Request;

class LoansController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Loan::all())->response();
    }

    public function create(Request $request)
    {
        $loan = new Loan();
        $loan = $this->mapInputToModelFields($loan, $request->data['attributes']);
        $loan->save();

        return $this->jsonApi->init($loan)->response(true);
    }
}
