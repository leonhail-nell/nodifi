<?php

namespace App\Http\Controllers;

use App\Box\Box;

class BoxController extends Controller
{
    public function __construct(private Box $box)
    {

    }

    public function token()
    {
        return response()->json(['token' => $this->box->token()]);
    }
}
